<?php

namespace App\Http\Controllers;

use App\Models\Fournisseur;
use Illuminate\Http\Request;

class FournisseurController extends Controller
{
    public function index()
    {
        $fournisseurs = Fournisseur::withCount('commandes')->orderBy('nom')->get();

        return view('fournisseurs.index', compact('fournisseurs'));
    }

    public function show(Fournisseur $fournisseur)
    {
        $fournisseur->load('commandes.article');

        return view('fournisseurs.show', compact('fournisseur'));
    }
}
