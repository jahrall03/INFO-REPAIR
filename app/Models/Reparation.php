<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Reparation extends Model
{
    protected $table = 'reparations';

    protected $fillable = [
        'appareil_id',
        'user_id',
        'description_panne',
        'diagnostic',
        'travail_effectue',
        'statut',
        'date_depot',
        'date_fin_prevue',
        'date_fin_reelle',
        'cout_estime',
        'cout_final',
    ];

    protected function casts(): array
    {
        return [
            'date_depot' => 'date',
            'date_fin_prevue' => 'date',
            'date_fin_reelle' => 'date',
            'cout_estime' => 'decimal:2',
            'cout_final' => 'decimal:2',
        ];
    }

    // Une réparation appartient à un appareil
    public function appareil(): BelongsTo
    {
        return $this->belongsTo(Appareil::class);
    }

    // Une réparation peut être attribuée à un technicien
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Une réparation peut avoir plusieurs paiements
    public function paiements(): HasMany
    {
        return $this->hasMany(Paiement::class);
    }
}
