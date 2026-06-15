@extends('layouts.app')

@section('page_title', 'Stock ' . $stock->article_code)
@section('page_description', $stock->designation ?? 'Analyse Optimine 243')

@section('content')
<div class="space-y-6">
    <nav class="text-sm text-slate-600">
        <ol class="flex items-center gap-2 flex-wrap">
            <li><a href="{{ route('dashboard') }}" class="hover:text-orange-600 font-medium">Dashboard</a></li>
            <li><span class="text-slate-400">/</span></li>
            <li><a href="{{ route('stocks.index') }}" class="hover:text-orange-600 font-medium">Stocks</a></li>
            <li><span class="text-slate-400">/</span></li>
            <li class="font-semibold text-slate-900">{{ $stock->article_code }}</li>
        </ol>
    </nav>

    <div class="flex flex-wrap items-start justify-between gap-4">
        <div>
            <h1 class="text-3xl font-bold text-slate-900">{{ $stock->article_code }}</h1>
            <p class="text-slate-600 mt-2 max-w-2xl">{{ $stock->designation }}</p>
            @if($stock->warehouse)
                <p class="text-sm text-slate-600 mt-1">Entrepôt : <strong class="text-slate-900">{{ $stock->warehouse }}</strong></p>
            @endif
        </div>
        @if($article)
            <a href="{{ route('articles.show', $article) }}" class="btn-secondary text-sm">Voir fiche article Laravel</a>
        @endif
    </div>

    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <div class="card p-5">
            <p class="text-xs font-semibold text-slate-600 uppercase">Stock disponible</p>
            <p class="text-3xl font-bold text-slate-900 mt-2">{{ number_format($stock->stock_on_hand, 0) }}</p>
        </div>
        <div class="card p-5">
            <p class="text-xs font-semibold text-slate-600 uppercase">Point de commande</p>
            <p class="text-3xl font-bold text-orange-600 mt-2">{{ number_format($stock->calculated_reorder_point, 0) }}</p>
        </div>
        <div class="card p-5">
            <p class="text-xs font-semibold text-slate-600 uppercase">EOQ calculé</p>
            <p class="text-3xl font-bold text-slate-900 mt-2">{{ number_format($stock->calculated_eoq, 0) }}</p>
        </div>
        <div class="card p-5">
            <p class="text-xs font-semibold text-slate-600 uppercase">Statut</p>
            @if($stock->avg_monthly_consumption == 0 && $stock->calculated_reorder_point == 0 && $stock->calculated_eoq == 0)
                <p class="text-2xl font-bold text-slate-500 mt-2">Inactif</p>
            @elseif($stock->stock_on_hand <= 0)
                <p class="text-2xl font-bold text-red-600 mt-2">En Rupture</p>
            @elseif($stock->stock_on_hand <= $stock->calculated_reorder_point)
                <p class="text-2xl font-bold text-amber-600 mt-2">Alerte</p>
            @else
                <p class="text-2xl font-bold text-emerald-600 mt-2">Sain</p>
            @endif
        </div>
    </div>

    <x-ai-predictor
        :ai-result="$aiResult"
        :ia-online="$iaOnline"
        :predict-route="route('stocks.predict', $stock)"
        :article-code="$stock->article_code"
    />

    <div class="card p-6">
        <h3 class="font-bold text-slate-900 mb-4">Historique de consommation (JDE)</h3>
        <div class="grid grid-cols-2 md:grid-cols-5 gap-4 text-center">
            @foreach(['3' => 'last_3_months_cons', '6' => 'last_6_months_cons', '12' => 'last_12_months_cons', '18' => 'last_18_months_cons', '24' => 'last_24_months_cons'] as $months => $field)
                <div class="rounded-2xl bg-slate-50 border border-slate-200 p-4">
                    <p class="text-xs font-semibold text-slate-600">{{ $months }} mois</p>
                    <p class="text-lg font-bold text-slate-900 mt-1">{{ number_format($stock->{$field}, 1) }}</p>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
