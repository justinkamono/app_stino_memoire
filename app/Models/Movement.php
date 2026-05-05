<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\MovementHistory;

class Movement extends Model
{
    protected $fillable = [
        'article_id',
        'quantity',
        'movement_type',
        'transaction_date',
        'production_tonnage',
        'reference_jde'
    ];

    protected $casts = [
        'transaction_date' => 'datetime',
        'production_tonnage' => 'decimal:2',
    ];

    public function article()
    {
        return $this->belongsTo(Article::class);
    }

    public function histories()
    {
        return $this->hasMany(MovementHistory::class);
    }
}
