<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Equipment extends Model
{
    protected $fillable = [
        'nom',
        'type',
        'chemin_critique',
    ];

    protected $casts = [
        'chemin_critique' => 'boolean',
    ];

    public function getMTTR(): float
    {
        return $this->chemin_critique ? 8.0 : 24.0;
    }
}
