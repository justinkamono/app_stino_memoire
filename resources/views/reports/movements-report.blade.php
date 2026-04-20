@extends('layouts.app')

@section('page_title', 'Rapport: Mouvements Stock')
@section('page_description', 'Analyse des mouvements de stock')

@section('content')
<div class="space-y-6">
    <!-- FILTERS -->
    <div class="card p-6">
        <h3 class="font-bold text-slate-900 mb-4">Filtrer par Période</h3>
        <form method="GET" action="{{ route('reports.movements.report') }}" class="flex gap-3">
            <input type="date" name="start_date" value="{{ $startDate->format('Y-m-d') }}" class="input-base flex-1">
            <input type="date" name="end_date" value="{{ $endDate->format('Y-m-d') }}" class="input-base flex-1">
            <button type="submit" class="btn btn-primary">Filtrer</button>
        </form>
    </div>

    <!-- HEADER STATS -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
        <div class="card p-4">
            <p class="text-xs text-slate-600 font-semibold uppercase">Total Mouvements</p>
            <p class="text-3xl font-bold text-slate-900 mt-2">{{ $totalMovements }}</p>
        </div>
        <div class="card p-4">
            <p class="text-xs text-slate-600 font-semibold uppercase">Entrées</p>
            <p class="text-3xl font-bold text-emerald-600 mt-2">{{ $inboundQuantity }}</p>
        </div>
        <div class="card p-4">
            <p class="text-xs text-slate-600 font-semibold uppercase">Sorties</p>
            <p class="text-3xl font-bold text-orange-600 mt-2">{{ $outboundQuantity }}</p>
        </div>
        <div class="card p-4">
            <p class="text-xs text-slate-600 font-semibold uppercase">Net</p>
            <p class="text-3xl font-bold @if($inboundQuantity - $outboundQuantity >= 0) text-emerald-600 @else text-red-600 @endif mt-2">
                {{ $inboundQuantity - $outboundQuantity }}
            </p>
        </div>
    </div>

    <!-- EXPORT BUTTON -->
    <div class="flex gap-3">
        <a href="{{ route('reports.movements.export-csv') }}?start_date={{ $startDate->format('Y-m-d') }}&end_date={{ $endDate->format('Y-m-d') }}" class="btn btn-primary">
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

    <!-- TABLE MOVEMENTS -->
    <div class="card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-slate-50 border-b border-slate-200">
                    <tr class="text-left text-slate-600 font-semibold">
                        <th class="px-6 py-3">ID</th>
                        <th class="px-6 py-3">Article</th>
                        <th class="px-6 py-3">Type</th>
                        <th class="px-6 py-3 text-right">Quantité</th>
                        <th class="px-6 py-3 text-right">Stock Avant</th>
                        <th class="px-6 py-3 text-right">Stock Après</th>
                        <th class="px-6 py-3">Date</th>
                        <th class="px-6 py-3">Utilisateur</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @forelse($movements as $movement)
                    <tr class="hover:bg-slate-50 transition-colors">
                        <td class="px-6 py-4 text-sm text-slate-600">#{{ $movement->id }}</td>
                        <td class="px-6 py-4">
                            <a href="{{ route('articles.show', $movement->article) }}" class="font-semibold text-slate-900 hover:text-orange-600">
                                {{ $movement->article?->name ?? 'N/A' }}
                            </a>
                        </td>
                        <td class="px-6 py-4">
                            @if($movement->movement_type === 'entree')
                                <span class="badge badge-success">Entrée</span>
                            @else
                                <span class="badge badge-danger">Sortie</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-right">
                            <span class="font-semibold @if($movement->movement_type === 'entree') text-emerald-600 @else text-red-600 @endif">
                                @if($movement->movement_type === 'entree') + @else - @endif{{ $movement->quantity }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-right text-slate-900 font-semibold">
                            {{ $movement->stock_before }}
                        </td>
                        <td class="px-6 py-4 text-right text-slate-900 font-semibold">
                            {{ $movement->stock_after }}
                        </td>
                        <td class="px-6 py-4 text-sm text-slate-600">
                            {{ $movement->created_at->format('d/m/Y H:i') }}
                        </td>
                        <td class="px-6 py-4 text-sm">
                            <span class="badge badge-info">{{ $movement->user?->name ?? 'System' }}</span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td class="px-6 py-8 text-center text-slate-500" colspan="8">
                            Aucun mouvement pour cette période
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- NOTES -->
    <div class="card p-6">
        <h4 class="font-bold text-slate-900 mb-2">Notes</h4>
        <p class="text-slate-600 text-sm">
            Les mouvements de stock incluent toutes les entrées et sorties d'articles. 
            Utilisez les filtres pour affiner votre recherche par période.
        </p>
    </div>
</div>
@endsection
