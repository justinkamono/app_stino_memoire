<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Fournisseur extends Model
{
    protected $fillable = [
        'nom',
        'pays_origine',
        'port_transit',
        'delai_moyen',
    ];

    protected $casts = [
        'delai_moyen' => 'integer',
    ];

    public function commandes(): HasMany
    {
        return $this->hasMany(CommandeFournisseur::class);
    }

    public function getTauxFiabilite(): float
    {
        if ($this->delai_moyen <= 0) {
            return 1.0;
        }

        $score = 1.0 - min(0.9, $this->delai_moyen / 100.0);
        return round(max(0.0, min(1.0, $score)), 2);
    }
}
