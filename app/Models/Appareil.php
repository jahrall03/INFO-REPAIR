<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Appareil extends Model
{
    protected $table = 'appareils';

    protected $fillable = [
        'client_id',
        'type_appareil',
        'marque',
        'modele',
        'numero_serie',
        'description',
    ];

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    public function reparations(): HasMany
    {
        return $this->hasMany(Reparation::class);
    }
}
