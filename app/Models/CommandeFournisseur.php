<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Carbon\Carbon;

class CommandeFournisseur extends Model
{
    protected $fillable = [
        'fournisseur_id',
        'article_id',
        'commande_id',
        'date_commande',
        'date_livraison_prevue',
        'date_livraison_reelle',
        'quantite_commandee',
        'statut',
    ];

    protected $casts = [
        'date_commande' => 'datetime',
        'date_livraison_prevue' => 'datetime',
        'date_livraison_reelle' => 'datetime',
        'quantite_commandee' => 'float',
    ];

    public function fournisseur(): BelongsTo
    {
        return $this->belongsTo(Fournisseur::class);
    }

    public function article(): BelongsTo
    {
        return $this->belongsTo(Article::class);
    }

    public function calculerRetard(): int
    {
        if (! $this->date_livraison_prevue || ! $this->date_livraison_reelle) {
            return 0;
        }

        return max(0, Carbon::parse($this->date_livraison_reelle)->diffInDays(Carbon::parse($this->date_livraison_prevue), false));
    }

    public function getFiabilite(): float
    {
        $retard = $this->calculerRetard();
        $fiabilite = max(0.0, 1.0 - ($retard / 30.0));
        return round(min(1.0, $fiabilite), 2);
    }
}
