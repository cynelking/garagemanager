<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Vehicule extends Model
{
    protected $fillable = [
        'immatriculation', 'marque', 'modele', 'couleur',
        'annee', 'kilometrage', 'carrosserie', 'energie', 'boite'
    ];

    public function reparations(): HasMany
    {
        return $this->hasMany(Reparation::class);
    }
}