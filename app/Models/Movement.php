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

    public function article()
    {
        return $this->belongsTo(Article::class);
    }
}
