<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        $this->call([
            TechnicienSeeder::class,
            VehiculeSeeder::class,
            ReparationSeeder::class,
        ]);
    }
}