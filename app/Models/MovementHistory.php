<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MovementHistory extends Model
{
    protected $fillable = [
        'movement_id',
        'article_id',
        'user_id',
        'action',
        'quantity',
        'movement_type',
        'stock_before',
        'stock_after',
        'transaction_date',
        'reference_jde',
        'production_tonnage',
        'notes',
    ];

    protected $casts = [
        'transaction_date' => 'datetime',
        'production_tonnage' => 'decimal:2',
    ];

    public function movement()
    {
        return $this->belongsTo(Movement::class);
    }

    public function article()
    {
        return $this->belongsTo(Article::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
