<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Client extends Model
{
    protected $fillable = [
        'nom',
        'prenom',
        'telephone',
        'email',
        'adresse',
    ];

    // Un client possède plusieurs appareils
    public function appareils(): HasMany
    {
        return $this->hasMany(Appareil::class);
    }
}