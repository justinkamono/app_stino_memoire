@extends('layouts.app')

@section('page_title', 'Commande fournisseur : ' . $commandeFournisseur->commande_id)
@section('page_description', 'Détails de la commande fournisseur sélectionnée.')

@section('content')
<div class="space-y-6">
    <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
        <div class="grid gap-4 md:grid-cols-2">
            <div>
                <h3 class="text-lg font-semibold text-slate-900">Commande</h3>
                <p class="text-sm text-slate-600 mt-2">Référence : <strong>{{ $commandeFournisseur->commande_id }}</strong></p>
                <p class="text-sm text-slate-600">Fournisseur : <strong>{{ $commandeFournisseur->fournisseur->nom ?? 'N/A' }}</strong></p>
                <p class="text-sm text-slate-600">Date commande : <strong>{{ $commandeFournisseur->date_commande?->format('Y-m-d') }}</strong></p>
                <p class="text-sm text-slate-600">Statut : <strong>{{ $commandeFournisseur->statut }}</strong></p>
            </div>

            <div>
                <h3 class="text-lg font-semibold text-slate-900">Article commandé</h3>
                <p class="text-sm text-slate-600 mt-2">Code : <strong>{{ $commandeFournisseur->article->item_code ?? 'N/A' }}</strong></p>
                <p class="text-sm text-slate-600">Désignation : <strong>{{ $commandeFournisseur->article->designation ?? 'N/A' }}</strong></p>
                <p class="text-sm text-slate-600">Quantité : <strong>{{ $commandeFournisseur->quantite_commandee }}</strong></p>
                <p class="text-sm text-slate-600">Date livraison prévue : <strong>{{ $commandeFournisseur->date_livraison_prevue?->format('Y-m-d') ?? 'N/A' }}</strong></p>
                <p class="text-sm text-slate-600">Date livraison réelle : <strong>{{ $commandeFournisseur->date_livraison_reelle?->format('Y-m-d') ?? 'N/A' }}</strong></p>
            </div>
        </div>
    </div>
</div>
@endsection
