<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Casts\Attribute;

class Article extends Model
{
    protected static function booted()
    {
        static::addGlobalScope('warehouse_manager', function (\Illuminate\Database\Eloquent\Builder $builder) {
            if (auth()->check() && auth()->user()->role === 'manager' && auth()->user()->warehouse) {
                $builder->whereHas('stockRecord', function ($q) {
                    $q->where('warehouse', auth()->user()->warehouse);
                });
            }
        });
    }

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

    protected $appends = [
        'code_sap',
        'lead_time_jours',
        'stock_securite',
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

    protected function codeSap(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->item_code,
            set: fn ($value) => ['item_code' => $value],
        );
    }

    protected function leadTimeJours(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->lead_time_days,
            set: fn ($value) => ['lead_time_days' => $value],
        );
    }

    protected function stockSecurite(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->safety_stock,
            set: fn ($value) => ['safety_stock' => $value],
        );
    }

    public function estCritique(): bool
    {
        return (bool) $this->is_critical;
    }

    public function getJoursCouverture(): int
    {
        $stock = $this->current_stock ?? 0;

        if ($stock <= 0) {
            return 0;
        }

        return (int) floor($stock / max(1, $this->averageDailyConsumption()));
    }

    public function averageDailyConsumption(int $days = 30): float
    {
        $days = max(1, $days);
        $consumption = abs($this->movements()
            ->where('quantity', '<', 0)
            ->where('transaction_date', '>=', now()->subDays($days))
            ->sum('quantity'));

        if ($consumption <= 0) {
            return 1.0;
        }

        return round($consumption / $days, 2);
    }

    public function commandes(): HasMany
    {
        return $this->hasMany(CommandeFournisseur::class);
    }

    public function alertes(): HasMany
    {
        return $this->hasMany(AlerteRupture::class);
    }

    public function niveauStocks(): HasMany
    {
        return $this->hasMany(NiveauStock::class);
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

    public function stockRecord(): \Illuminate\Database\Eloquent\Relations\HasOne
    {
        return $this->hasOne(Stock::class, 'article_code', 'item_code');
    }
}