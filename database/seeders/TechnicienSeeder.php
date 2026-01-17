<?php

namespace Database\Seeders;

use App\Models\Technicien;
use Illuminate\Database\Seeder;

class TechnicienSeeder extends Seeder
{
    public function run()
    {
        $techniciens = [
            ['nom' => 'Martin', 'prenom' => 'Pierre', 'specialite' => 'Mécanique moteur'],
            ['nom' => 'Dubois', 'prenom' => 'Sophie', 'specialite' => 'Carrosserie'],
            ['nom' => 'Lefevre', 'prenom' => 'Thomas', 'specialite' => 'Électricité automobile'],
            ['nom' => 'Moreau', 'prenom' => 'Julie', 'specialite' => 'Climatisation'],
            ['nom' => 'Bernard', 'prenom' => 'Lucas', 'specialite' => 'Freinage'],
            ['nom' => 'Petit', 'prenom' => 'Marie', 'specialite' => 'Diagnostic électronique'],
            ['nom' => 'Robert', 'prenom' => 'Antoine', 'specialite' => 'Système de direction'],
            ['nom' => 'Richard', 'prenom' => 'Camille', 'specialite' => 'Pneumatiques'],
        ];

        foreach ($techniciens as $technicien) {
            Technicien::create($technicien);
        }
    }
}