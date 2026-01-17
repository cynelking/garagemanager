<?php

namespace App\Http\Controllers;

use App\Models\Vehicule;
use App\Models\Technicien;
use App\Models\Reparation;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_vehicules' => Vehicule::count(),
            'total_techniciens' => Technicien::count(),
            'total_reparations' => Reparation::count(),
            'reparations_ce_mois' => Reparation::whereMonth('date', Carbon::now()->month)->count(),
            'technicien_plus_actif' => Technicien::withCount('reparations')
                ->orderByDesc('reparations_count')
                ->first(),
            'vehicules_par_energie' => Vehicule::selectRaw('energie, count(*) as count')
                ->whereNotNull('energie')
                ->groupBy('energie')
                ->get(),
        ];

        return view('dashboard', compact('stats'));
    }
}