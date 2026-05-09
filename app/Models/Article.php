<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Casts\Attribute;

class Article extends Model
{
    /**
     * Les attributs qui peuvent être assignés en masse.
     * Note: 'category' est le nom réel de la colonne dans votre migration.
     */
    protected $fillable = [
        'item_code',
        'designation',
        'category',
        'unit_price',
        'lead_time_days',
        'current_stock',
        'safety_stock',
        'is_critical'
    ];

    /**
     * Le cast des attributs pour assurer le bon type de données en PHP.
     */
    protected $casts = [
        'unit_price' => 'decimal:2',
        'lead_time_days' => 'integer',
        'current_stock' => 'integer',
        'safety_stock' => 'integer',
        'is_critical' => 'boolean',
    ];

    /**
     * Pont de compatibilité pour le contrôleur.
     * Votre contrôleur utilise 'category_abc', mais votre base utilise 'category'.
     * Cette fonction permet de lire/écrire 'category_abc' de manière transparente.
     */
    protected function categoryAbc(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->category,
            set: fn ($value) => ['category' => $value],
        );
    }

    /**
     * Relation avec les mouvements de stock.
     */
    public function movements(): HasMany
    {
        return $this->hasMany(Movement::class);
    }

    /**
     * Relation avec les prédictions IA.
     */
    public function predictions(): HasMany
    {
        return $this->hasMany(Prediction::class);
    }
}