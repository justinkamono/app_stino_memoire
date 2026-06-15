@extends('layouts.app')

@section('page_title', 'Alerte : ' . ($alerteRupture->article->designation ?? 'Article inconnu'))
@section('page_description', 'Détails de l’alerte de rupture de stock.')

@section('content')
<div class="space-y-6">
    <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
        <div class="grid gap-4 md:grid-cols-2">
            <div>
                <h3 class="text-lg font-semibold text-slate-900">Alerte</h3>
                <p class="text-sm text-slate-600 mt-2">Article : <strong>{{ $alerteRupture->article->designation ?? 'N/A' }}</strong></p>
                <p class="text-sm text-slate-600">Niveau de risque : <strong>{{ $alerteRupture->niveau_risque }}</strong></p>
                <p class="text-sm text-slate-600">Jours avant rupture : <strong>{{ $alerteRupture->jours_avant_rupture }}</strong></p>
                <p class="text-sm text-slate-600">Probabilité : <strong>{{ number_format($alerteRupture->probabilite * 100, 0) }}%</strong></p>
                <p class="text-sm text-slate-600">Générée le : <strong>{{ $alerteRupture->date_generation?->format('Y-m-d H:i') }}</strong></p>
            </div>

            <div>
                <h3 class="text-lg font-semibold text-slate-900">Modèle prédictif</h3>
                <p class="text-sm text-slate-600 mt-2">Type : <strong>{{ $alerteRupture->modelePredictif->type ?? 'N/A' }}</strong></p>
                <p class="text-sm text-slate-600">Version : <strong>{{ $alerteRupture->modelePredictif->version ?? 'N/A' }}</strong></p>
                <p class="text-sm text-slate-600">Date entraînement : <strong>{{ $alerteRupture->modelePredictif ? $alerteRupture->modelePredictif->{'date_entraînement'}?->format('Y-m-d') : 'N/A' }}</strong></p>
                <p class="text-sm text-slate-600">Précision : <strong>{{ number_format($alerteRupture->modelePredictif->accuracy * 100, 1) }}%</strong></p>
            </div>
        </div>
    </div>
</div>
@endsection
