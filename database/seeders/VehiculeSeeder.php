<?php

namespace Database\Seeders;

use App\Models\Vehicule;
use Illuminate\Database\Seeder;

class VehiculeSeeder extends Seeder
{
    public function run()
    {
        $vehicules = [
            ['immatriculation' => 'AB-123-CD', 'marque' => 'Renault', 'modele' => 'Clio', 'couleur' => 'Bleu', 'annee' => 2020, 'kilometrage' => 45000, 'carrosserie' => 'Berline', 'energie' => 'essence', 'boite' => 'manuelle'],
            ['immatriculation' => 'EF-456-GH', 'marque' => 'Peugeot', 'modele' => '3008', 'couleur' => 'Gris', 'annee' => 2019, 'kilometrage' => 78000, 'carrosserie' => 'SUV', 'energie' => 'diesel', 'boite' => 'automatique'],
            ['immatriculation' => 'IJ-789-KL', 'marque' => 'Tesla', 'modele' => 'Model 3', 'couleur' => 'Blanc', 'annee' => 2022, 'kilometrage' => 15000, 'carrosserie' => 'Berline', 'energie' => 'électrique', 'boite' => 'automatique'],
            ['immatriculation' => 'MN-012-OP', 'marque' => 'Toyota', 'modele' => 'Yaris', 'couleur' => 'Rouge', 'annee' => 2021, 'kilometrage' => 32000, 'carrosserie' => 'Citadine', 'energie' => 'hybride', 'boite' => 'automatique'],
            ['immatriculation' => 'QR-345-ST', 'marque' => 'BMW', 'modele' => 'Série 3', 'couleur' => 'Noir', 'annee' => 2018, 'kilometrage' => 95000, 'carrosserie' => 'Berline', 'energie' => 'diesel', 'boite' => 'automatique'],
            ['immatriculation' => 'UV-678-WX', 'marque' => 'Citroën', 'modele' => 'C3', 'couleur' => 'Vert', 'annee' => 2020, 'kilometrage' => 51000, 'carrosserie' => 'Citadine', 'energie' => 'essence', 'boite' => 'manuelle'],
            ['immatriculation' => 'YZ-901-AB', 'marque' => 'Audi', 'modele' => 'Q5', 'couleur' => 'Gris métallisé', 'annee' => 2019, 'kilometrage' => 67000, 'carrosserie' => 'SUV', 'energie' => 'diesel', 'boite' => 'automatique'],
            ['immatriculation' => 'CD-234-EF', 'marque' => 'Volkswagen', 'modele' => 'Golf', 'couleur' => 'Bleu marine', 'annee' => 2021, 'kilometrage' => 28000, 'carrosserie' => 'Compacte', 'energie' => 'essence', 'boite' => 'manuelle'],
            ['immatriculation' => 'GH-567-IJ', 'marque' => 'Mercedes', 'modele' => 'Classe A', 'couleur' => 'Argent', 'annee' => 2022, 'kilometrage' => 12000, 'carrosserie' => 'Berline', 'energie' => 'essence', 'boite' => 'automatique'],
            ['immatriculation' => 'KL-890-MN', 'marque' => 'Ford', 'modele' => 'Focus', 'couleur' => 'Orange', 'annee' => 2020, 'kilometrage' => 43000, 'carrosserie' => 'Break', 'energie' => 'diesel', 'boite' => 'manuelle'],
        ];

        foreach ($vehicules as $vehicule) {
            Vehicule::create($vehicule);
        }
    }
}