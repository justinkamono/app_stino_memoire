@extends('layouts.app')

@section('page_title', 'Rapports & Exports')
@section('page_description', 'Générez et exportez vos rapports d\'analyse')

@section('content')
<div class="space-y-8">
    <!-- RAPPORT CARDS -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <!-- Predictions Report Card -->
        <div class="card overflow-hidden group hover:shadow-lg transition-all duration-300">
            <div class="bg-gradient-to-r from-blue-500 to-blue-600 px-6 py-8">
                <svg class="w-12 h-12 text-white mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                </svg>
                <h3 class="text-2xl font-bold text-white">{{ $predictionsCount }}</h3>
                <p class="text-blue-100 mt-1">Prédictions IA</p>
            </div>
            <div class="p-6">
                <p class="text-sm text-slate-600 mb-4">Rapport détaillé de toutes les analyses prédictives</p>
                <div class="space-y-2">
                    <a href="{{ route('reports.predictions.report') }}" class="btn btn-primary w-full">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                        Voir Rapport
                    </a>
                    <a href="{{ route('reports.predictions.export-csv') }}" class="btn btn-outline w-full">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                        Export CSV
                    </a>
                </div>
            </div>
        </div>

        <!-- Movements Report Card -->
        <div class="card overflow-hidden group hover:shadow-lg transition-all duration-300">
            <div class="bg-gradient-to-r from-emerald-500 to-emerald-600 px-6 py-8">
                <svg class="w-12 h-12 text-white mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4"/>
                </svg>
                <h3 class="text-2xl font-bold text-white">{{ $movementsCount }}</h3>
                <p class="text-emerald-100 mt-1">Mouvements Stock</p>
            </div>
            <div class="p-6">
                <p class="text-sm text-slate-600 mb-4">Analyse des entrées et sorties de stock</p>
                <div class="space-y-2">
                    <a href="{{ route('reports.movements.report') }}" class="btn btn-primary w-full">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                        Voir Rapport
                    </a>
                    <a href="{{ route('reports.movements.export-csv') }}" class="btn btn-outline w-full">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                        Export CSV
                    </a>
                </div>
            </div>
        </div>

        <!-- Summary Card -->
        <div class="card overflow-hidden group hover:shadow-lg transition-all duration-300">
            <div class="bg-gradient-to-r from-orange-500 to-orange-600 px-6 py-8">
                <svg class="w-12 h-12 text-white mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                </svg>
                <h3 class="text-2xl font-bold text-white">{{ $articlesCount }}</h3>
                <p class="text-orange-100 mt-1">Articles Suivis</p>
            </div>
            <div class="p-6">
                <p class="text-sm text-slate-600 mb-4">Vue d'ensemble de votre inventaire</p>
                <a href="{{ route('articles.index') }}" class="btn btn-primary w-full">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                    </svg>
                    Voir Articles
                </a>
            </div>
        </div>
    </div>

    <!-- TOP ARTICLES -->
    <div class="card p-6">
        <h3 class="text-xl font-bold text-slate-900 mb-4">Articles les Plus Analysés</h3>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="border-b border-slate-200">
                    <tr class="text-left text-slate-600 font-semibold">
                        <th class="pb-3">Article</th>
                        <th class="pb-3 text-right">Prédictions</th>
                        <th class="pb-3">Stock Actuel</th>
                        <th class="pb-3">Catégorie</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @foreach($topArticles as $article)
                    <tr class="hover:bg-slate-50 transition-colors">
                        <td class="py-3">
                            <a href="{{ route('articles.show', $article) }}" class="font-semibold text-slate-900 hover:text-orange-600">
                                {{ $article->name }}
                            </a>
                        </td>
                        <td class="py-3 text-right">
                            <span class="badge badge-primary">{{ $article->predictions_count }}</span>
                        </td>
                        <td class="py-3">{{ $article->current_stock ?? 0 }} unités</td>
                        <td class="py-3"><span class="badge badge-info">{{ $article->category ?? 'N/A' }}</span></td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- RECENT PREDICTIONS -->
    <div class="card p-6">
        <h3 class="text-xl font-bold text-slate-900 mb-4">Dernières Prédictions</h3>
        <div class="space-y-3">
            @foreach($recentPredictions as $prediction)
            <div class="flex items-center justify-between p-4 bg-slate-50 rounded-lg hover:bg-slate-100 transition-colors">
                <div class="flex-1">
                    <p class="font-semibold text-slate-900">{{ $prediction->article?->name ?? 'Article' }}</p>
                    <p class="text-xs text-slate-600 mt-1">
                        Prédit: <strong>{{ $prediction->predicted_demand }}</strong> unités | 
                        Confiance: <strong>{{ round($prediction->confidence_score, 1) }}%</strong>
                    </p>
                </div>
                <div class="text-right text-xs text-slate-600">
                    {{ $prediction->prediction_date->format('d/m/Y H:i') }}
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
