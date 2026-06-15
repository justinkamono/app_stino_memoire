@extends('layouts.app')

@section('page_title', 'Modèle : ' . $modelePredictif->type)
@section('page_description', 'Détails du modèle et des alertes associées.')

@section('content')
<div class="space-y-6">
    <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
        <div class="grid gap-4 md:grid-cols-2">
            <div>
                <h3 class="text-lg font-semibold text-slate-900">Informations du modèle</h3>
                <p class="text-sm text-slate-600 mt-2">Type : <strong>{{ $modelePredictif->type }}</strong></p>
                <p class="text-sm text-slate-600">Version : <strong>{{ $modelePredictif->version ?? 'N/A' }}</strong></p>
                <p class="text-sm text-slate-600">Date d'entraînement : <strong>{{ $modelePredictif->{'date_entraînement'}?->format('Y-m-d H:i') ?? 'N/A' }}</strong></p>
                <p class="text-sm text-slate-600">Précision : <strong>{{ number_format($modelePredictif->accuracy * 100, 1) }}%</strong></p>
                <p class="text-sm text-slate-600">Alertes totales : <strong>{{ $modelePredictif->alertes->count() }}</strong></p>
            </div>

            <div>
                <h3 class="text-lg font-semibold text-slate-900">Alertes générées</h3>
                <div class="mt-3 space-y-3">
                    @forelse($modelePredictif->alertes as $alerte)
                        <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4">
                            <p class="font-semibold text-slate-900">{{ $alerte->article->designation ?? 'Article inconnu' }}</p>
                            <p class="text-sm text-slate-600">Risque : {{ $alerte->niveau_risque }} • Probabilité : {{ number_format($alerte->probabilite * 100, 0) }}%</p>
                        </div>
                    @empty
                        <p class="text-sm text-slate-500">Aucune alerte associée pour ce modèle.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
