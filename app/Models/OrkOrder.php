<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Support\Collection;

class OrkOrder extends Model
{
    protected $fillable = [
        'wo_id',
        'date_debut',
        'date_fin_reelle',
        'type_maintenance',
    ];

    protected $casts = [
        'date_debut' => 'datetime',
        'date_fin_reelle' => 'datetime',
    ];

    public function getConsommations(): Collection
    {
        return collect([
            ['resource' => 'pièces', 'quantite' => 1],
            ['resource' => 'main_d\u2019oeuvre', 'quantite' => 2],
        ]);
    }
}
