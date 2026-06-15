@extends('layouts.app')

@section('page_title', 'Prédictions IA')
@section('page_description', 'Analyses et recommandations intelligentes de stock')

@section('content')
<div class="space-y-6 animate-slideUp">
    <!-- HEADER ACTION -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-bold text-slate-900">
                Prédictions IA 
                @if(request()->has('warehouse'))
                    - Magasin: <span class="text-violet-600">{{ request('warehouse') }}</span>
                @endif
            </h1>
            <p class="text-slate-600 mt-2">{{ $predictions->count() }} prédiction(s) disponible(s)</p>
        </div>
        <div class="flex items-center gap-3">
            @if(auth()->check() && auth()->user()->isAdmin() && request()->has('warehouse'))
            <a href="{{ route('predictions.index') }}" class="btn-secondary inline-flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                Retour aux Magasins
            </a>
            @endif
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

    <!-- PREDICTIONS TABLE -->
    <div class="card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="text-left" style="background: linear-gradient(to right, #f8fafc, #f1f5f9)">
                        <th class="py-3.5 px-6 text-xs font-bold text-slate-500 uppercase tracking-wider">Article</th>
                        <th class="py-3.5 px-6 text-xs font-bold text-slate-500 uppercase tracking-wider text-center">Confiance IA</th>
                        <th class="py-3.5 px-6 text-xs font-bold text-slate-500 uppercase tracking-wider text-right">Demande Prédite</th>
                        <th class="py-3.5 px-6 text-xs font-bold text-slate-500 uppercase tracking-wider text-center">Recommandation (EOQ · ROP)</th>
                        <th class="py-3.5 px-6 text-xs font-bold text-slate-500 uppercase tracking-wider text-center">Détails Période</th>
                        <th class="py-3.5 px-6 text-xs font-bold text-slate-500 uppercase tracking-wider text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @forelse($predictions as $prediction)
                    <tr class="group hover:bg-slate-50/50 transition-colors duration-150">
                        {{-- Article --}}
                        <td class="py-4 px-6">
                            <div class="flex items-center gap-3">
                                <div class="w-1 h-10 rounded-full flex-shrink-0 bg-violet-500"></div>
                                <div class="min-w-0">
                                    <p class="font-bold text-slate-900 text-sm">{{ $prediction->article->item_code }}</p>
                                    <p class="text-xs text-slate-500 mt-0.5 max-w-xs truncate">{{ $prediction->article->designation }}</p>
                                    @if(auth()->check() && auth()->user()->isAdmin() && $prediction->article->stockRecord && $prediction->article->stockRecord->warehouse)
                                        <span class="inline-block mt-1 px-1.5 py-0.5 bg-slate-100 text-slate-600 text-[10px] font-bold rounded">Magasin: {{ $prediction->article->stockRecord->warehouse }}</span>
                                    @endif
                                </div>
                            </div>
                        </td>

                        {{-- Confiance IA --}}
                        <td class="py-4 px-6 text-center">
                            <div class="flex flex-col justify-center items-center gap-1.5 w-full max-w-[120px] mx-auto">
                                <span class="font-bold text-violet-600">{{ round($prediction->confidence_score, 1) }}%</span>
                                <div class="w-full h-1.5 bg-slate-100 rounded-full overflow-hidden">
                                    <div class="h-full bg-gradient-to-r from-violet-400 to-violet-600 transition-all duration-500"
                                         style="width: {{ min(100, $prediction->confidence_score) }}%"></div>
                                </div>
                            </div>
                        </td>

                        {{-- Demande Prédite --}}
                        <td class="py-4 px-6 text-right">
                            <div class="flex flex-col items-end gap-1">
                                <span class="font-bold text-orange-600 text-base">{{ (int) $prediction->predicted_demand }}</span>
                                <span class="text-[10px] uppercase font-bold text-slate-400">unités</span>
                            </div>
                        </td>

                        {{-- EOQ · ROP --}}
                        <td class="py-4 px-6 text-center">
                            <div class="flex flex-col items-center gap-1.5">
                                <div class="flex flex-wrap justify-center gap-1.5">
                                    <span class="inline-flex items-center gap-1 px-2 py-1 rounded-lg bg-emerald-50 border border-emerald-100 text-xs font-semibold text-emerald-700" title="Quantité Optimale de Commande">
                                        <span class="text-emerald-500">EOQ</span>
                                        {{ (int) $prediction->suggested_eoq }}
                                    </span>
                                    <span class="inline-flex items-center gap-1 px-2 py-1 rounded-lg bg-blue-50 border border-blue-100 text-xs font-semibold text-blue-700" title="Point de Commande Minimal">
                                        <span class="text-blue-500">ROP</span>
                                        {{ (int) $prediction->suggested_reorder_point }}
                                    </span>
                                </div>
                            </div>
                        </td>

                        {{-- Détails Période --}}
                        <td class="py-4 px-6 text-center">
                            <div class="flex flex-col items-center gap-0.5 text-xs text-slate-600">
                                <span class="font-medium text-slate-900">{{ $prediction->target_period->format('F Y') }}</span>
                                <span class="text-[10px] text-slate-400">Généré le {{ $prediction->prediction_date->format('d/m/y H:i') }}</span>
                            </div>
                        </td>

                        {{-- Action --}}
                        <td class="py-4 px-6 text-right">
                            <a href="{{ route('articles.show', $prediction->article) }}" 
                               class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-bold bg-white border border-slate-200 text-slate-700 hover:bg-slate-50 hover:text-violet-700 hover:border-violet-300 transition-all shadow-sm">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                </svg>
                                Voir
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="py-20 text-center">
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
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        @if(method_exists($predictions, 'hasPages') && $predictions->hasPages())
        <div class="px-6 py-4 border-t border-slate-100 bg-slate-50/50">
            {{ $predictions->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
