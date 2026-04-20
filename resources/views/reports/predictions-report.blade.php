@extends('layouts.app')

@section('page_title', 'Rapport: Prédictions IA')
@section('page_description', 'Analyse détaillée de toutes les prédictions')

@section('content')
<div class="space-y-6">
    <!-- HEADER STATS -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
        <div class="card p-4">
            <p class="text-xs text-slate-600 font-semibold uppercase">Total Prédictions</p>
            <p class="text-3xl font-bold text-slate-900 mt-2">{{ $predictions->count() }}</p>
        </div>
        <div class="card p-4">
            <p class="text-xs text-slate-600 font-semibold uppercase">Articles</p>
            <p class="text-3xl font-bold text-slate-900 mt-2">{{ $totalArticles }}</p>
        </div>
        <div class="card p-4">
            <p class="text-xs text-slate-600 font-semibold uppercase">Confiance Moyenne</p>
            <p class="text-3xl font-bold text-emerald-600 mt-2">{{ round($averageConfidence, 1) }}%</p>
        </div>
        <div class="card p-4">
            <p class="text-xs text-slate-600 font-semibold uppercase">Période</p>
            <p class="text-sm font-semibold text-slate-900 mt-2">{{ $dateRange['start'] }} - {{ $dateRange['end'] }}</p>
        </div>
    </div>

    <!-- EXPORT BUTTON -->
    <div class="flex gap-3">
        <a href="{{ route('reports.predictions.export-csv') }}" class="btn btn-primary">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
            </svg>
            Télécharger CSV
        </a>
        <button onclick="window.print()" class="btn btn-secondary">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2h2m2 4H7a2 2 0 01-2-2v-4a2 2 0 012-2h10a2 2 0 012 2v4a2 2 0 01-2 2zm0 0h6"/>
            </svg>
            Imprimer
        </button>
    </div>

    <!-- TABLE PREDICTIONS -->
    <div class="card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-slate-50 border-b border-slate-200">
                    <tr class="text-left text-slate-600 font-semibold">
                        <th class="px-6 py-3">Article</th>
                        <th class="px-6 py-3 text-right">Demande Prévue</th>
                        <th class="px-6 py-3 text-right">Point Réappro</th>
                        <th class="px-6 py-3 text-right">EOQ</th>
                        <th class="px-6 py-3 text-right">Confiance</th>
                        <th class="px-6 py-3">Date Prédiction</th>
                        <th class="px-6 py-3">Période Cible</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @forelse($predictions as $prediction)
                    <tr class="hover:bg-slate-50 transition-colors">
                        <td class="px-6 py-4">
                            <a href="{{ route('articles.show', $prediction->article) }}" class="font-semibold text-slate-900 hover:text-orange-600">
                                {{ $prediction->article?->name ?? 'N/A' }}
                            </a>
                        </td>
                        <td class="px-6 py-4 text-right">
                            <span class="font-semibold text-slate-900">{{ $prediction->predicted_demand }}</span> unités
                        </td>
                        <td class="px-6 py-4 text-right">
                            <span class="font-semibold text-slate-900">{{ $prediction->suggested_reorder_point }}</span>
                        </td>
                        <td class="px-6 py-4 text-right">
                            <span class="font-semibold text-slate-900">{{ round($prediction->suggested_eoq, 0) }}</span>
                        </td>
                        <td class="px-6 py-4 text-right">
                            <span class="badge @if($prediction->confidence_score >= 90) badge-success @elseif($prediction->confidence_score >= 75) badge-warning @else badge-danger @endif">
                                {{ round($prediction->confidence_score, 1) }}%
                            </span>
                        </td>
                        <td class="px-6 py-4 text-sm text-slate-600">
                            {{ $prediction->prediction_date->format('d/m/Y H:i') }}
                        </td>
                        <td class="px-6 py-4 text-sm text-slate-600">
                            {{ $prediction->target_period->format('m/Y') }}
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td class="px-6 py-8 text-center text-slate-500" colspan="7">
                            Aucune prédiction disponible
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- LEGEND -->
    <div class="card p-6">
        <h4 class="font-bold text-slate-900 mb-3">Légende</h4>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm">
            <div>
                <p class="font-semibold text-slate-900 mb-1">Demande Prévue</p>
                <p class="text-slate-600">Quantité estimée nécessaire pour la période cible</p>
            </div>
            <div>
                <p class="font-semibold text-slate-900 mb-1">Point Réappro</p>
                <p class="text-slate-600">Niveau minimum de stock pour déclencher une commande</p>
            </div>
            <div>
                <p class="font-semibold text-slate-900 mb-1">EOQ (Economic Order Quantity)</p>
                <p class="text-slate-600">Quantité économique de commande optimale</p>
            </div>
        </div>
    </div>
</div>
@endsection
