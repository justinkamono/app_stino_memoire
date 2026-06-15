<?php

namespace App\Http\Controllers;

use App\Models\CommandeFournisseur;
use Illuminate\Http\Request;

class CommandeFournisseurController extends Controller
{
    public function index()
    {
        $commandes = CommandeFournisseur::with(['fournisseur', 'article'])
            ->orderBy('date_commande', 'desc')
            ->paginate(20);

        return view('commande_fournisseurs.index', compact('commandes'));
    }

    public function show(CommandeFournisseur $commandeFournisseur)
    {
        $commandeFournisseur->load(['fournisseur', 'article']);

        return view('commande_fournisseurs.show', compact('commandeFournisseur'));
    }
}
