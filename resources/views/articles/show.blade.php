@extends('layouts.app')

@section('page_title', $article->item_code)
@section('page_description', $article->designation)

@section('content')
<div class="space-y-6">
    <nav class="text-sm text-slate-600">
        <ol class="flex items-center gap-2 flex-wrap">
            <li><a href="{{ route('dashboard') }}" class="hover:text-orange-600 font-medium">Dashboard</a></li>
            <li><span class="text-slate-400">/</span></li>
            <li><a href="{{ route('articles.index') }}" class="hover:text-orange-600 font-medium">Articles</a></li>
            <li><span class="text-slate-400">/</span></li>
            <li class="font-semibold text-slate-900">{{ $article->item_code }}</li>
        </ol>
    </nav>

    <div class="flex flex-wrap items-start justify-between gap-4">
        <div class="flex items-start gap-4">
            <a href="{{ route('articles.index') }}" class="p-2 rounded-xl border border-slate-200 hover:bg-slate-50 text-orange-600 transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            </a>
            <div>
                <div class="flex flex-wrap items-center gap-2 mb-2">
                    <h1 class="text-3xl font-bold text-slate-900">{{ $article->item_code }}</h1>
                    <span class="px-3 py-1 rounded-full text-xs font-bold
                        @if($article->category === 'A') bg-amber-100 text-amber-900 border border-amber-200
                        @elseif($article->category === 'B') bg-blue-100 text-blue-900 border border-blue-200
                        @else bg-slate-100 text-slate-800 border border-slate-200 @endif">
                        ABC {{ $article->category }}
                    </span>
                    @if($article->is_critical)
                        <span class="px-3 py-1 rounded-full bg-red-100 text-red-800 text-xs font-bold border border-red-200">Critique</span>
                    @endif
                </div>
                <p class="text-slate-600">{{ $article->designation }}</p>
            </div>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('articles.edit', $article) }}" class="btn-secondary text-sm">Modifier</a>
            @if($stockRecord)
                <a href="{{ route('stocks.show', $stockRecord) }}" class="btn-primary text-sm">Stock JDE</a>
            @endif
        </div>
    </div>

    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <div class="card p-5 hover:shadow-md transition-shadow">
            <p class="text-xs font-semibold text-slate-600 uppercase">Stock actuel</p>
            <p class="text-3xl font-bold text-slate-900 mt-2">{{ number_format($article->current_stock) }}</p>
        </div>
        <div class="card p-5 hover:shadow-md transition-shadow">
            <p class="text-xs font-semibold text-slate-600 uppercase">Prix unitaire</p>
            <p class="text-3xl font-bold text-orange-600 mt-2">${{ number_format($article->unit_price, 2) }}</p>
        </div>
        <div class="card p-5 hover:shadow-md transition-shadow">
            <p class="text-xs font-semibold text-slate-600 uppercase">Lead time</p>
            <p class="text-3xl font-bold text-slate-900 mt-2">{{ $article->lead_time_days }} <span class="text-sm font-medium text-slate-600">j</span></p>
        </div>
        <div class="card p-5 hover:shadow-md transition-shadow">
            <p class="text-xs font-semibold text-slate-600 uppercase">Mouvements</p>
            <p class="text-3xl font-bold text-slate-900 mt-2">{{ $movements->count() }}</p>
        </div>
    </div>

    <x-ai-predictor
        :ai-result="$aiResult"
        :ia-online="$iaOnline"
        :predict-route="route('articles.predict', $article)"
        :article-code="$article->item_code"
    />

    @if($latestPrediction)
        <div class="card p-6">
            <h3 class="font-bold text-slate-900">Dernière prédiction enregistrée (Laravel)</h3>
            <p class="text-sm text-slate-600 mt-1">{{ $latestPrediction->prediction_date->format('d/m/Y H:i') }}</p>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mt-4">
                <div class="rounded-2xl bg-slate-50 border border-slate-200 p-4">
                    <p class="text-xs text-slate-600">Demande</p>
                    <p class="text-xl font-bold text-slate-900">{{ $latestPrediction->predicted_demand }} u</p>
                </div>
                <div class="rounded-2xl bg-slate-50 border border-slate-200 p-4">
                    <p class="text-xs text-slate-600">Confiance</p>
                    <p class="text-xl font-bold text-emerald-600">{{ round($latestPrediction->confidence_score, 1) }}%</p>
                </div>
                <div class="rounded-2xl bg-slate-50 border border-slate-200 p-4">
                    <p class="text-xs text-slate-600">ROP</p>
                    <p class="text-xl font-bold text-slate-900">{{ $latestPrediction->suggested_reorder_point }} u</p>
                </div>
                <div class="rounded-2xl bg-slate-50 border border-slate-200 p-4">
                    <p class="text-xs text-slate-600">EOQ</p>
                    <p class="text-xl font-bold text-orange-600">{{ $latestPrediction->suggested_eoq }} u</p>
                </div>
            </div>
        </div>
    @endif

    <div class="card overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-200">
            <h3 class="font-bold text-slate-900">Mouvements récents</h3>
            <p class="text-sm text-slate-600 mt-1">30 derniers enregistrements</p>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="bg-slate-50 text-left">
                        <th class="py-4 px-6 font-bold text-slate-900">Date</th>
                        <th class="py-4 px-6 font-bold text-slate-900">Référence</th>
                        <th class="py-4 px-6 font-bold text-slate-900 text-right">Quantité</th>
                        <th class="py-4 px-6 font-bold text-slate-900 text-right">Production</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($movements as $movement)
                        <tr class="hover:bg-slate-50 transition-colors">
                            <td class="py-4 px-6 font-medium text-slate-900">{{ $movement->transaction_date }}</td>
                            <td class="py-4 px-6 text-slate-600">{{ $movement->reference_jde ?? '—' }}</td>
                            <td class="py-4 px-6 text-right font-bold text-slate-900">{{ (int) $movement->quantity }}</td>
                            <td class="py-4 px-6 text-right text-slate-600">{{ $movement->production_tonnage ?? '—' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="py-12 text-center text-slate-600">Aucun mouvement.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
