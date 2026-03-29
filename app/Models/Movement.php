<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Movement extends Model
{
    protected $fillable = [
        'article_id',
        'quantity',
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
}
