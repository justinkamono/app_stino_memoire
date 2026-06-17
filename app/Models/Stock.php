<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Stock extends Model
{
    protected static function booted()
    {
        static::addGlobalScope('warehouse_manager', function (\Illuminate\Database\Eloquent\Builder $builder) {
            if (auth()->check() && auth()->user()->role === 'manager' && auth()->user()->warehouse) {
                $builder->where('warehouse', auth()->user()->warehouse);
            }
        });
    }

    protected $fillable = [
        'warehouse',
        'article_code',
        'designation',
        'category_class',
        'current_min_qty',
        'current_max_qty',
        'avg_monthly_consumption',
        'unit_cost',
        'stock_on_hand',
        'quantity_on_order',
        'lead_time_days',
        'last_3_months_cons',
        'last_6_months_cons',
        'last_12_months_cons',
        'last_18_months_cons',
        'last_24_months_cons',
        'is_critical',
        'calculated_eoq',
        'calculated_safety_stock',
        'calculated_reorder_point',
        'inventory_value',
        'ai_predicted_demand',
    ];

    protected $casts = [
        'is_critical' => 'boolean',
        'lead_time_days' => 'integer',
    ];

    public function article(): BelongsTo
    {
        return $this->belongsTo(Article::class, 'article_code', 'item_code');
    }

    public function isRuptureImminente(): bool
    {
        return (float) $this->stock_on_hand <= (float) $this->calculated_reorder_point;
    }

    public function getStatutDashboardAttribute(): array
    {
        $soh = (float) $this->stock_on_hand;
        $ai = (float) $this->ai_predicted_demand;
        $rop = (float) $this->calculated_reorder_point;
        $avg = (float) $this->avg_monthly_consumption;

        if ($soh <= 0) {
            // Si l'IA a prédit une demande ou si le ROP est > 0, c'est une rupture
            // Si l'IA n'est pas encore passée (null), on se fie à l'historique
            if ($ai > 0 || $rop > 0 || ($this->ai_predicted_demand === null && $avg > 0)) {
                return ['label' => 'Ruptures', 'color' => 'bg-red-100 text-red-700 border-red-200'];
            }
            return ['label' => 'Inactifs', 'color' => 'bg-slate-100 text-slate-700 border-slate-200'];
        }

        if ($soh <= $rop) {
            return ['label' => 'Sous ROP', 'color' => 'bg-amber-100 text-amber-700 border-amber-200'];
        }

        if ($rop <= 0 && $avg <= 0) {
            return ['label' => 'Morts', 'color' => 'bg-slate-600 text-white border-slate-700'];
        }

        return ['label' => 'Sains', 'color' => 'bg-emerald-100 text-emerald-700 border-emerald-200'];
    }
}
