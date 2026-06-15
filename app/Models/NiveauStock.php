<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class NiveauStock extends Model
{
    protected $fillable = [
        'article_id',
        'date_snapshot',
        'stock_disponible',
        'stock_en_commande',
        'stock_reserve',
    ];

    protected $casts = [
        'date_snapshot' => 'datetime',
        'stock_disponible' => 'float',
        'stock_en_commande' => 'float',
        'stock_reserve' => 'float',
    ];

    public function article(): BelongsTo
    {
        return $this->belongsTo(Article::class);
    }

    public function calculerCouverture(): int
    {
        if ($this->stock_reserve <= 0) {
            return 0;
        }

        return (int) floor($this->stock_disponible / $this->stock_reserve);
    }

    public function isEnRupture(): bool
    {
        return $this->stock_disponible <= $this->stock_reserve;
    }
}
