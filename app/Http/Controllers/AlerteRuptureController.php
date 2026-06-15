<?php

namespace App\Http\Controllers;

use App\Models\AlerteRupture;
use Illuminate\Http\Request;

class AlerteRuptureController extends Controller
{
    public function index()
    {
        // On récupère les stocks en rupture (stock <= ROP ou stock <= 0)
        $alertes = \App\Models\Stock::whereColumn('stock_on_hand', '<=', 'calculated_reorder_point')
            ->orWhere('stock_on_hand', '<=', 0)
            ->orderBy('stock_on_hand', 'asc')
            ->paginate(20);

        return view('alertes.index', compact('alertes'));
    }

    public function show(AlerteRupture $alerteRupture)
    {
        $alerteRupture->load(['article', 'modelePredictif']);

        return view('alertes.show', compact('alerteRupture'));
    }
}
