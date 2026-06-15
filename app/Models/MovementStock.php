<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MovementStock extends Model
{
    protected $table = 'movements';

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
        'quantity' => 'float',
        'unit_cost' => 'float',
        'production_tonnage' => 'float',
    ];

    public function article(): BelongsTo
    {
        return $this->belongsTo(Article::class);
    }

    public function getTypeLibelle(): string
    {
        $types = [
            'IM' => 'Import',
            'IR' => 'Inventaire',
            'IT' => 'Interne',
        ];

        return $types[$this->type_doc] ?? ($this->movement_type ?: 'Inconnu');
    }

    public function calculerValeur(): float
    {
        return abs($this->quantity) * ($this->unit_cost ?? 0.0);
    }
}
