<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Technicien extends Model
{
    protected $fillable = ['nom', 'prenom', 'specialite'];

    public function reparations(): HasMany
    {
        return $this->hasMany(Reparation::class);
    }
}