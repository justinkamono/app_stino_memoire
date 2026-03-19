<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
    protected $fillable = [
        'item_code',
        'designation',
        'category_abc',
        'unit_price',
        'lead_time_days',
        'current_stock',
        'is_critical'
    ];

    public function movements()
    {
        return $this->hasMany(Movement::class);
    }

    public function predictions()
    {
        return $this->hasMany(Prediction::class);
    }
}
