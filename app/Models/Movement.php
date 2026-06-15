<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\MovementHistory;

class Movement extends Model
{
    protected static function booted()
    {
        static::addGlobalScope('warehouse_manager', function (\Illuminate\Database\Eloquent\Builder $builder) {
            if (auth()->check() && auth()->user()->role === 'manager' && auth()->user()->warehouse) {
                $builder->where('warehouse_id', auth()->user()->warehouse);
            }
        });
    }

    protected $fillable = [
        'article_id',
        'type_doc',
        'movement_type',
        'quantity',
        'unit_cost',
        'warehouse_id',
        'source_doc',
        'transaction_date',
        'production_tonnage',
        'reference_jde',
    ];

    protected $casts = [
        'transaction_date' => 'datetime',
        'production_tonnage' => 'decimal:2',
        'unit_cost' => 'float',
        'quantity' => 'float',
    ];

    public function article()
    {
        return $this->belongsTo(Article::class);
    }

    public function histories()
    {
        return $this->hasMany(MovementHistory::class);
    }

    public function getTypeLibelle(): string
    {
        $types = [
            'IM' => 'Import',
            'IR' => 'Inventaire',
            'IT' => 'Interne',
        ];

        return $types[$this->type_doc] ?? ($this->movement_type ?? 'Inconnu');
    }

    public function calculerValeur(): float
    {
        return abs($this->quantity) * ($this->unit_cost ?? 0.0);
    }
}
