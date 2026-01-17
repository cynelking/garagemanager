<?php

namespace App\Http\Controllers;

use App\Models\Reparation;
use App\Models\Vehicule;
use App\Models\Technicien;
use Illuminate\Http\Request;

class ReparationController extends Controller
{
    public function index(Request $request)
    {
        $query = Reparation::with(['vehicule', 'technicien']);

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where('objet_reparation', 'like', "%{$search}%");
        }

        if ($request->filled('date_from')) {
            $query->where('date', '>=', $request->input('date_from'));
        }

        if ($request->filled('date_to')) {
            $query->where('date', '<=', $request->input('date_to'));
        }

        $reparations = $query->latest()->paginate(10);

        return view('reparations.index', compact('reparations'));
    }

    public function create()
    {
        $vehicules = Vehicule::orderBy('marque')->get();
        $techniciens = Technicien::orderBy('nom')->get();
        return view('reparations.create', compact('vehicules', 'techniciens'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'vehicule_id' => 'required|exists:vehicules,id',
            'technicien_id' => 'required|exists:techniciens,id',
            'date' => 'required|date',
            'duree_main_oeuvre' => 'nullable|integer|min:1|max:480',
            'objet_reparation' => 'required|string|min:5|max:2000',
        ]);

        Reparation::create($validated);

        return redirect()->route('reparations.index')
            ->with('success', 'Réparation enregistrée avec succès.');
    }

    public function show(Reparation $reparation)
    {
        $reparation->load(['vehicule', 'technicien']);
        return view('reparations.show', compact('reparation'));
    }

    public function edit(Reparation $reparation)
    {
        $vehicules = Vehicule::orderBy('marque')->get();
        $techniciens = Technicien::orderBy('nom')->get();
        return view('reparations.edit', compact('reparation', 'vehicules', 'techniciens'));
    }

    public function update(Request $request, Reparation $reparation)
    {
        $validated = $request->validate([
            'vehicule_id' => 'required|exists:vehicules,id',
            'technicien_id' => 'required|exists:techniciens,id',
            'date' => 'required|date',
            'duree_main_oeuvre' => 'nullable|integer|min:1|max:480',
            'objet_reparation' => 'required|string|min:5|max:2000',
        ]);

        $reparation->update($validated);

        return redirect()->route('reparations.index')
            ->with('success', 'Réparation mise à jour.');
    }

    public function destroy(Reparation $reparation)
    {
        $reparation->delete();
        return redirect()->route('reparations.index')
            ->with('success', 'Réparation supprimée.');
    }
}