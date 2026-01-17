<?php

namespace Database\Seeders;

use App\Models\Reparation;
use App\Models\Vehicule;
use App\Models\Technicien;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class ReparationSeeder extends Seeder
{
    public function run()
    {
        $vehicules = Vehicule::all();
        $techniciens = Technicien::all();
        
        $descriptions = [
            'Vidange complète avec changement du filtre à huile',
            'Remplacement des plaquettes de frein avant et arrière',
            'Changement des pneus été + équilibrage',
            'Diagnostic électronique complet du moteur',
            'Réparation climatisation : recharge de gaz',
            'Changement de la courroie de distribution',
            'Révision complète 60 000 km',
            'Remplacement du pare-brise fissuré',
            'Réparation du système électrique : phares LED',
            'Nettoyage des injecteurs + décalaminage',
            'Changement de l\'embrayage complet',
            'Réparation de la carrosserie (aile avant droite)',
            'Changement des amortisseurs avant',
            'Révision de la boîte de vitesse automatique',
            'Installation système audio haut de gamme',
            'Contrôle technique + mise en conformité',
            'Changement de la batterie 12V',
            'Réparation du système de direction assistée',
            'Nettoyage du filtre à particules (FAP)',
            'Révision climatisation hivernale',
        ];

        for ($i = 0; $i < 30; $i++) {
            $date = Carbon::now()->subDays(rand(0, 90));
            
            Reparation::create([
                'vehicule_id' => $vehicules->random()->id,
                'technicien_id' => $techniciens->random()->id,
                'date' => $date->format('Y-m-d'),
                'duree_main_oeuvre' => rand(30, 240),
                'objet_reparation' => $descriptions[array_rand($descriptions)],
                'created_at' => $date,
                'updated_at' => $date,
            ]);
        }
    }
}