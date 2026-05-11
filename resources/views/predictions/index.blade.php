@extends('layouts.app')

@section('page_title', 'Prédictions IA')
@section('page_description', 'Analyses et recommandations intelligentes de stock')

@section('content')
<div class="space-y-6 animate-slideUp">
    <!-- HEADER ACTION -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-bold text-slate-900">Prédictions IA</h1>
            <p class="text-slate-600 mt-2">{{ $predictions->count() }} prédiction(s) disponible(s)</p>
        </div>
        <div class="flex items-center gap-3">
            <div class="flex gap-2">
                <a href="{{ route('predictions.export.excel') }}" class="btn-primary inline-flex items-center gap-2" title="Exporter en Excel">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    Excel
                </a>
                <a href="{{ route('predictions.export.csv') }}" class="btn-secondary inline-flex items-center gap-2" title="Exporter en CSV">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    CSV
                </a>
            </div>
            <a href="{{ route('articles.index') }}" class="btn-primary btn-lg shadow-lg">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                </svg>
                Lancer une Analyse
            </a>
        </div>
    </div>

    <!-- SEARCH BAR -->
    <div class="card p-6">
        <form method="GET" action="{{ route('predictions.index') }}" class="flex items-center gap-2">
            <div class="flex-1 relative">
                <svg class="w-5 h-5 absolute left-3 top-1/2 transform -translate-y-1/2 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
                <input 
                    type="text" 
                    name="search" 
                    placeholder="Rechercher par code article ou désignation..." 
                    value="{{ $search }}"
                    class="w-full pl-10 pr-4 py-2 rounded-lg border border-slate-300 focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-all"
                />
            </div>
            <button 
                type="submit" 
                class="px-6 py-2 rounded-lg bg-blue-600 text-white hover:bg-blue-700 transition-colors font-medium"
            >
                Rechercher
            </button>
            @if($search)
            <a 
                href="{{ route('predictions.index') }}" 
                class="px-6 py-2 rounded-lg bg-slate-200 text-slate-700 hover:bg-slate-300 transition-colors font-medium"
            >
                Réinitialiser
            </a>
            @endif
        </form>
    </div>

    <!-- PREDICTIONS GRID -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($predictions as $prediction)
        <div class="card overflow-hidden group hover:shadow-xl hover:scale-105 transition-all duration-300">
            <!-- Header -->
            <div class="bg-gradient-to-r from-violet-500 to-violet-600 px-6 py-4">
                <div class="flex items-start justify-between">
                    <div>
                        <h3 class="text-lg font-bold text-white">{{ $prediction->article->item_code }}</h3>
                        <p class="text-sm text-violet-100 mt-1 truncate">{{ $prediction->article->designation }}</p>
                    </div>
                    <a href="{{ route('articles.show', $prediction->article) }}" class="p-2 rounded-lg hover:bg-white/20 text-white transition-all duration-300" title="Voir l'article">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4m-4-6l6 6m0 0l-6 6m6-6H3"/>
                        </svg>
                    </a>
                </div>
            </div>

            <!-- Content -->
            <div class="p-6 space-y-4">
                <!-- Confidence Score -->
                <div class="p-4 rounded-lg bg-gradient-to-br from-violet-50 to-violet-100 border border-violet-200">
                    <div class="flex items-center justify-between mb-3">
                        <p class="text-xs font-bold text-slate-900 uppercase tracking-widest">Confiance IA</p>
                        <p class="text-2xl font-bold text-violet-600">{{ round($prediction->confidence_score, 1) }}%</p>
                    </div>
                    <div class="w-full h-2.5 bg-slate-200 rounded-full overflow-hidden">
                        <div 
                            class="h-full bg-gradient-to-r from-violet-400 to-violet-600 transition-all duration-500"
                            style="width: {{ min(100, $prediction->confidence_score) }}%"
                        ></div>
                    </div>
                </div>

                <!-- Predicted Demand -->
                <div class="p-4 rounded-lg bg-gradient-to-br from-orange-50 to-orange-100 border border-orange-200">
                    <p class="text-xs font-bold text-slate-900 uppercase tracking-widest">Demande Prédite</p>
                    <p class="text-2xl font-bold text-orange-600 mt-2">{{ (int) $prediction->predicted_demand }}</p>
                    <p class="text-xs text-slate-600 mt-1">unités</p>
                </div>

                <!-- Reorder Point -->
                <div class="p-4 rounded-lg bg-gradient-to-br from-blue-50 to-blue-100 border border-blue-200">
                    <p class="text-xs font-bold text-slate-900 uppercase tracking-widest">Point de Commande</p>
                    <p class="text-2xl font-bold text-blue-600 mt-2">{{ (int) $prediction->suggested_reorder_point }}</p>
                    <p class="text-xs text-slate-600 mt-1">unités minimum</p>
                </div>

                <!-- EOQ -->
                <div class="p-4 rounded-lg bg-gradient-to-br from-emerald-50 to-emerald-100 border border-emerald-200">
                    <p class="text-xs font-bold text-slate-900 uppercase tracking-widest">Quantité Optimale</p>
                    <p class="text-2xl font-bold text-emerald-600 mt-2">{{ (int) $prediction->suggested_eoq }}</p>
                    <p class="text-xs text-slate-600 mt-1">par commande</p>
                </div>

                <!-- Meta Information -->
                <div class="pt-4 border-t border-slate-200 space-y-1 text-xs text-slate-600">
                    <p><strong>Prédiction:</strong> {{ $prediction->prediction_date->format('d/m/Y à H:i') }}</p>
                    <p><strong>Période:</strong> {{ $prediction->target_period->format('F Y') }}</p>
                </div>
            </div>
        </div>
        @empty
        <div class="col-span-full">
            <div class="card overflow-hidden py-20">
                <div class="flex flex-col items-center justify-center space-y-4">
                    <div class="w-16 h-16 rounded-2xl bg-slate-100 flex items-center justify-center">
                        <svg class="w-8 h-8 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9 5a4 4 0 100-8 4 4 0 000 8z"/>
                        </svg>
                    </div>
                    <div class="text-center">
                        <p class="text-slate-900 font-bold text-lg">Aucune prédiction disponible</p>
                        <p class="text-slate-600 text-sm mt-1">Allez dans Articles et lancez l'analyse IA pour générer des prédictions.</p>
                    </div>
                    <a href="{{ route('articles.index') }}" class="btn-primary mt-4">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                        </svg>
                        Voir les Articles
                    </a>
                </div>
            </div>
        </div>
        @endforelse
    </div>
</div>
@endsection
