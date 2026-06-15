<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Support\Str;

class ModelePredictif extends Model
{
    protected $fillable = [
        'type',
        'version',
        'date_entraînement',
        'accuracy',
    ];

    protected $casts = [
        'date_entraînement' => 'datetime',
        'accuracy' => 'float',
    ];

    public function alertes(): HasMany
    {
        return $this->hasMany(AlerteRupture::class);
    }

    public function predire(Article $article): AlerteRupture
    {
        $niveauRisque = $article->is_critical ? 'Critique' : 'Moyen';
        $joursAvantRupture = max(0, $article->getJoursCouverture());
        $probabilite = min(1.0, 0.05 + ($article->current_stock <= $article->safety_stock ? 0.6 : 0.1));

        return AlerteRupture::make([
            'modele_predictif_id' => $this->id,
            'article_id' => $article->id,
            'date_generation' => now(),
            'niveau_risque' => $niveauRisque,
            'jours_avant_rupture' => $joursAvantRupture,
            'probabilite' => round($probabilite, 2),
        ]);
    }

    public function entrainer($dataset): void
    {
        // Cette méthode est un stub pour représenter l'entraînement du modèle.
        // Elle peut être enrichie par la suite avec de la logique réelle.
    }
}
