@extends('layouts.app')

@section('page_title', 'Fournisseur : ' . $fournisseur->nom)
@section('page_description', 'Détails du fournisseur et commandes associées.')

@section('content')
<div class="space-y-6">
    <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
        <div class="grid gap-4 md:grid-cols-2">
            <div>
                <h3 class="text-lg font-semibold text-slate-900">Informations</h3>
                <p class="text-sm text-slate-600 mt-2">Nom : <strong>{{ $fournisseur->nom }}</strong></p>
                <p class="text-sm text-slate-600">Pays d'origine : <strong>{{ $fournisseur->pays_origine ?? 'N/A' }}</strong></p>
                <p class="text-sm text-slate-600">Port de transit : <strong>{{ $fournisseur->port_transit ?? 'N/A' }}</strong></p>
                <p class="text-sm text-slate-600">Délai moyen : <strong>{{ $fournisseur->delai_moyen }} jours</strong></p>
                <p class="text-sm text-slate-600">Fiabilité : <strong>{{ number_format($fournisseur->getTauxFiabilite() * 100, 0) }}%</strong></p>
            </div>

            <div>
                <h3 class="text-lg font-semibold text-slate-900">Commandes récentes</h3>
                <div class="mt-3 space-y-2">
                    @forelse($fournisseur->commandes as $commande)
                        <div class="rounded-2xl border border-slate-200 p-4 bg-slate-50">
                            <p class="font-semibold text-slate-900">{{ $commande->commande_id }}</p>
                            <p class="text-sm text-slate-600">Article : {{ $commande->article->designation ?? 'N/A' }}</p>
                            <p class="text-sm text-slate-600">Statut : {{ $commande->statut }}</p>
                        </div>
                    @empty
                        <p class="text-sm text-slate-500">Aucune commande associée pour le moment.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
