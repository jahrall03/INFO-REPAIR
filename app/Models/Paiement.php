<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Paiement extends Model
{
    protected $table = 'paiements';

    protected $fillable = [
        'reparation_id',
        'montant',
        'mode_paiement',
        'reference',
        'date_paiement',
        'observation',
    ];

    protected function casts(): array
    {
        return [
            'montant' => 'decimal:2',
            'date_paiement' => 'date',
        ];
    }

    public function reparation(): BelongsTo
    {
        return $this->belongsTo(Reparation::class);
    }
}
