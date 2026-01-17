<?php

namespace App\Http\Controllers;

use App\Models\Vehicule;
use Illuminate\Http\Request;

class VehiculeController extends Controller
{
    public function index(Request $request)
    {
        $query = Vehicule::query();

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function($q) use ($search) {
                $q->where('immatriculation', 'like', "%{$search}%")
                  ->orWhere('marque', 'like', "%{$search}%")
                  ->orWhere('modele', 'like', "%{$search}%")
                  ->orWhere('couleur', 'like', "%{$search}%");
            });
        }

        if ($request->filled('energie')) {
            $query->where('energie', $request->input('energie'));
        }

        $vehicules = $query->latest()->paginate(10);

        return view('vehicules.index', compact('vehicules'));
    }

    public function create()
    {
        return view('vehicules.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'immatriculation' => 'required|string|unique:vehicules|max:20',
            'marque' => 'required|string|max:50',
            'modele' => 'required|string|max:50',
            'couleur' => 'nullable|string|max:30',
            'annee' => 'nullable|integer|min:1900|max:' . date('Y'),
            'kilometrage' => 'nullable|integer|min:0',
            'carrosserie' => 'nullable|string|max:50',
            'energie' => 'nullable|string|in:essence,diesel,hybride,électrique',
            'boite' => 'nullable|string|in:manuelle,automatique',
        ]);

        Vehicule::create($validated);

        return redirect()->route('vehicules.index')
            ->with('success', 'Véhicule ajouté avec succès.');
    }

    public function show(Vehicule $vehicule)
    {
        return view('vehicules.show', compact('vehicule'));
    }

    public function edit(Vehicule $vehicule)
    {
        return view('vehicules.edit', compact('vehicule'));
    }

    public function update(Request $request, Vehicule $vehicule)
    {
        $validated = $request->validate([
            'immatriculation' => 'required|string|max:20|unique:vehicules,immatriculation,' . $vehicule->id,
            'marque' => 'required|string|max:50',
            'modele' => 'required|string|max:50',
            'couleur' => 'nullable|string|max:30',
            'annee' => 'nullable|integer|min:1900|max:' . date('Y'),
            'kilometrage' => 'nullable|integer|min:0',
            'carrosserie' => 'nullable|string|max:50',
            'energie' => 'nullable|string|in:essence,diesel,hybride,électrique',
            'boite' => 'nullable|string|in:manuelle,automatique',
        ]);

        $vehicule->update($validated);

        return redirect()->route('vehicules.index')
            ->with('success', 'Véhicule mis à jour.');
    }

    public function destroy(Vehicule $vehicule)
    {
        $vehicule->delete();
        return redirect()->route('vehicules.index')
            ->with('success', 'Véhicule supprimé.');
    }
}