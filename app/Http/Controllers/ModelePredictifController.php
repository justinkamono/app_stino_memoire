<?php

namespace App\Http\Controllers;

use App\Models\ModelePredictif;
use Illuminate\Http\Request;

class ModelePredictifController extends Controller
{
    public function index()
    {
        $modeles = ModelePredictif::withCount('alertes')
            ->orderBy('date_entraînement', 'desc')
            ->get();

        return view('modeles_predictifs.index', compact('modeles'));
    }

    public function show(ModelePredictif $modelePredictif)
    {
        $modelePredictif->load('alertes.article');

        return view('modeles_predictifs.show', compact('modelePredictif'));
    }
}
