<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Prediction extends Model
{
    protected static function booted()
    {
        static::addGlobalScope('warehouse_manager', function (\Illuminate\Database\Eloquent\Builder $builder) {
            if (auth()->check() && auth()->user()->role === 'manager' && auth()->user()->warehouse) {
                $builder->whereHas('article.stockRecord', function ($q) {
                    $q->where('warehouse', auth()->user()->warehouse);
                });
            }
        });
    }

    protected $fillable = [
        'article_id',
        'prediction_date',
        'target_period',
        'predicted_demand',
        'suggested_reorder_point',
        'predicted_safety_stock',
        'suggested_eoq',
        'confidence_score'
    ];

    protected $casts = [
        'prediction_date' => 'datetime',
        'target_period' => 'datetime',
        'predicted_safety_stock' => 'integer',
        'confidence_score' => 'float',
    ];

    public function article()
    {
        return $this->belongsTo(Article::class);
    }
}
