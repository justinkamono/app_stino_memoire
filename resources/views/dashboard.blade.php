@extends('layouts.app')

@section('page_title', 'Dashboard Optimine 243')
@section('page_description', 'Vue d\'ensemble de votre gestion de stocks minière')

@section('content')
<div class="space-y-8 animate-slideUp">
    <!-- SERVICE STATUS ALERT -->
    <div @class([
        'card p-4 flex items-center justify-between border-l-4',
        'border-l-emerald-500 bg-emerald-50' => $pythonServiceStatus['status'] === 'online',
        'border-l-red-500 bg-red-50' => $pythonServiceStatus['status'] !== 'online',
    ])>
        <div class="flex items-center gap-3">
            <div class="flex-shrink-0">
                @if($pythonServiceStatus['status'] === 'online')
                <svg class="w-6 h-6 text-emerald-600 animate-pulse" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/>
                </svg>
                @else
                <svg class="w-6 h-6 text-red-600" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-2h2v2zm0-4h-2V7h2v6z"/>
                </svg>
                @endif
            </div>
            <div>
                <h3 @class([
                    'font-bold',
                    'text-emerald-900' => $pythonServiceStatus['status'] === 'online',
                    'text-red-900' => $pythonServiceStatus['status'] !== 'online',
                ])>
                    Service IA - 
                    <span @class(['text-emerald-600' => $pythonServiceStatus['status'] === 'online', 'text-red-600' => $pythonServiceStatus['status'] !== 'online'])>
                        {{ $pythonServiceStatus['status'] === 'online' ? 'En ligne' : 'Indisponible' }}
                    </span>
                </h3>
                <p @class(['text-sm', 'text-emerald-700' => $pythonServiceStatus['status'] === 'online', 'text-red-700' => $pythonServiceStatus['status'] !== 'online'])>
                    {{ $pythonServiceStatus['message'] }}
                </p>
            </div>
        </div>
        <div class="text-right">
            <p class="text-xs @if($pythonServiceStatus['status'] === 'online') text-emerald-600 @else text-red-600 @endif font-mono" id="python-service-time">
                {{ $pythonServiceStatus['timestamp']->format('H:i:s') }}
            </p>
        </div>
    </div>

    @if($criticalAlerts->isNotEmpty())
    <div class="card bg-red-50 border border-red-200 p-4 mb-6">
        <div class="flex items-center justify-between gap-4 mb-4">
            <div>
                <h3 class="font-bold text-red-900">Alerte rupture de stock</h3>
                <p class="text-sm text-red-700 mt-1">{{ $criticalAlerts->count() }} article(s) en dessous de leur seuil de sécurité.</p>
            </div>
            <div class="text-right">
                <p class="font-bold text-red-900">{{ $criticalAlerts->count() }}</p>
                <p class="text-xs text-red-600">Articles à surveiller</p>
            </div>
        </div>
        <div class="grid gap-3 lg:grid-cols-3">
            @foreach($criticalAlerts as $alert)
            <div class="rounded-2xl bg-white/90 p-4 border border-red-200 shadow-sm">
                <div class="flex items-center justify-between mb-2">
                    <div>
                        <p class="text-xs uppercase tracking-wide text-slate-500">{{ $alert->item_code }}</p>
                        <p class="font-bold text-slate-900">{{ $alert->designation }}</p>
                    </div>
                    <span class="text-xs font-semibold text-red-700">Critique</span>
                </div>
                <div class="grid grid-cols-2 gap-3 text-sm text-slate-600">
                    <div class="bg-red-50 rounded-xl p-3">
                        <p class="font-semibold text-red-700">{{ $alert->current_stock }}</p>
                        <p class="mt-1">Stock actuel</p>
                    </div>
                    <div class="bg-slate-50 rounded-xl p-3">
                        <p class="font-semibold text-slate-900">{{ $alert->safety_stock }}</p>
                        <p class="mt-1">Seuil mini</p>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif

    <!-- BENTO GRID - KPI CARDS -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Card 1: Total Stock Value -->
        <div class="card group hover:scale-105">
            <div class="flex items-start justify-between mb-4">
                <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-orange-100 to-orange-50 flex items-center justify-center group-hover:from-orange-200 transition-all duration-300 shadow-sm">
                    <svg class="w-6 h-6 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <span class="text-xs font-bold text-slate-500 uppercase tracking-wide">Stock Total</span>
            </div>
            <p class="text-3xl font-bold text-slate-900 mb-2">${{ number_format($totalStockValue, 0, ',', ' ') }}</p>
            <p class="text-sm text-slate-600 mb-4">Valeur instantanée du stock</p>
            <div class="h-1.5 bg-slate-100 rounded-full overflow-hidden">
                <div class="h-full w-3/4 bg-gradient-to-r from-orange-400 to-orange-600 rounded-full"></div>
            </div>
        </div>

        <!-- Card 2: Number of Articles -->
        <div class="card group hover:scale-105">
            <div class="flex items-start justify-between mb-4">
                <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-blue-100 to-blue-50 flex items-center justify-center group-hover:from-blue-200 transition-all duration-300 shadow-sm">
                    <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                    </svg>
                </div>
                <span class="text-xs font-bold text-slate-500 uppercase tracking-wide">Articles</span>
            </div>
            <p class="text-3xl font-bold text-slate-900 mb-2">{{ $totalArticles }}</p>
            <p class="text-sm text-slate-600 mb-4">Références maintenues</p>
            <div class="flex gap-2">
                <span class="badge-success text-xs">{{ $activeArticles }} actifs</span>
                <span class="badge-warning text-xs">{{ $criticalArticles }} critiques</span>
            </div>
        </div>

        <!-- Card 3: AI Accuracy -->
        <div class="card group hover:scale-105">
            <div class="flex items-start justify-between mb-4">
                <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-emerald-100 to-emerald-50 flex items-center justify-center group-hover:from-emerald-200 transition-all duration-300 shadow-sm">
                    <svg class="w-6 h-6 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                    </svg>
                </div>
                <span class="text-xs font-bold text-slate-500 uppercase tracking-wide">Précision IA</span>
            </div>
            <p class="text-3xl font-bold text-slate-900 mb-2">{{ $aiAccuracyPercentage }}%</p>
            <p class="text-sm text-slate-600 mb-4">Precision du modele</p>
            <div class="h-1.5 bg-slate-100 rounded-full overflow-hidden">
                <div class="h-full bg-gradient-to-r from-emerald-400 to-emerald-600 rounded-full" style="width: {{ $aiAccuracyPercentage }}%;"></div>
            </div>
        </div>

        <!-- Card 4: Active Predictions -->
        <div class="card group hover:scale-105">
            <div class="flex items-start justify-between mb-4">
                <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-violet-100 to-violet-50 flex items-center justify-center group-hover:from-violet-200 transition-all duration-300 shadow-sm">
                    <svg class="w-6 h-6 text-violet-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9 5a4 4 0 100-8 4 4 0 000 8z"/>
                    </svg>
                </div>
                <span class="text-xs font-bold text-slate-500 uppercase tracking-wide">Prédictions</span>
            </div>
            <p class="text-3xl font-bold text-slate-900 mb-2">{{ $activePredictions->count() }}</p>
            <p class="text-sm text-slate-600 mb-4">Analyses en cours</p>
            <div class="h-1.5 bg-slate-100 rounded-full overflow-hidden">
                <div class="h-full w-2/3 bg-gradient-to-r from-violet-400 to-violet-600 rounded-full"></div>
            </div>
        </div>
    </div>

    <!-- MAIN ROW: PREDICTOR + ALERTS -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- IA PREDICTOR SECTION (2/3) -->
        <div class="lg:col-span-2 card overflow-hidden">
            <!-- Header with Gradient -->
            <div class="bg-gradient-to-r from-orange-500 to-orange-600 px-8 py-6">
                <div class="flex items-center justify-between mb-2">
                    <h3 class="text-xl font-bold text-white flex items-center gap-2">
                        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 2a10 10 0 100 20 10 10 0 000-20zm0 18a8 8 0 110-16 8 8 0 010 16zm3.5-9c.83 0 1.5-.67 1.5-1.5S16.33 8 15.5 8 14 8.67 14 9.5s.67 1.5 1.5 1.5zm-7 0c.83 0 1.5-.67 1.5-1.5S9.33 8 8.5 8 7 8.67 7 9.5 7.67 11 8.5 11zm3.5 6.5c2.33 0 4.31-1.46 5.11-3.5H6.89c.8 2.04 2.78 3.5 5.11 3.5z"/>
                        </svg>
                        Analyseur Prédictif IA
                    </h3>
                    <span class="badge bg-white/20 border-white/40 text-white font-bold">ACTIF</span>
                </div>
                <p class="text-sm text-orange-100">Analyse intelligente basée sur l'historique JD Edwards</p>
            </div>

            <!-- Predictor Content -->
            <div class="p-8">
                <div class="mb-8">
                    <h4 class="text-sm font-bold text-slate-900 mb-4 uppercase tracking-widest">Dernière Prédiction</h4>
                    <div class="grid grid-cols-3 gap-4">
                        <div class="card-subtle p-4">
                            <p class="text-xs text-slate-600 mb-1 font-semibold">Article</p>
                            <p class="font-bold text-slate-900 text-lg">{{ $latestPrediction ? $latestPrediction->article->designation : 'Aucune prédiction' }}</p>
                            <p class="text-xs text-slate-500 mt-2">{{ $latestPrediction ? $latestPrediction->article->category : '' }}</p>
                        </div>
                        <div class="card-subtle p-4">
                            <p class="text-xs text-slate-600 mb-1 font-semibold">Stock Prédit</p>
                            <p class="font-bold text-slate-900 text-lg">{{ $latestPrediction ? number_format($latestPrediction->predicted_demand, 0) : 0 }} unités</p>
                            <p class="text-xs text-orange-600 mt-2 font-semibold">
                                @if($latestPrediction)
                                    {{-- Idéalement, calculez cela dans le modèle Prediction --}}
                                    @php 
                                        $diff = $latestPrediction->predicted_demand - ($latestPrediction->article->current_stock ?? 0);
                                        $pct = ($latestPrediction->article->current_stock ?? 0) > 0 ? ($diff / $latestPrediction->article->current_stock) * 100 : 0;
                                    @endphp
                                    {{ $diff > 0 ? '↑' : '↓' }} {{ number_format(abs($pct), 0) }}%
                                @endif
                            </p>
                        </div>
                        <div class="card-subtle p-4">
                            <p class="text-xs text-slate-600 mb-1 font-semibold">Confiance</p>
                            <p class="font-bold text-emerald-600 text-lg">{{ $latestPrediction ? number_format($latestPrediction->confidence_score, 1) : 0 }}%</p>
                            <p class="text-xs text-slate-500 mt-2">
                                @if($latestPrediction)
                                    @if($latestPrediction->confidence_score >= 90) Très haute
                                    @elseif($latestPrediction->confidence_score >= 70) Haute
                                    @elseif($latestPrediction->confidence_score >= 50) Moyenne
                                    @else Faible @endif
                                @endif
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Analysis Chart (simplified) -->
                <div class="mb-6">
                    <h4 class="text-sm font-bold text-slate-900 mb-4 uppercase tracking-widest">Tendance (30 derniers jours)</h4>
                    <div class="bg-gradient-to-b from-emerald-50 to-slate-50 rounded-xl p-6 border border-slate-200 h-48 flex items-end gap-1 justify-between">
                        @php
                            $maxValue = !empty($chartData) ? max($chartData) : 1;
                            $dates = array_keys($chartData);
                            $values = array_values($chartData);
                        @endphp
                        @if(!empty($chartData))
                            @foreach($values as $value)
                                @php $height = $maxValue > 0 ? ($value / $maxValue) * 80 + 20 : 20; @endphp
                                <div class="flex-1 bg-gradient-to-t from-orange-400 to-orange-300 rounded-t-lg hover:from-orange-500 hover:to-orange-400 transition-all duration-300" style="height: {{ $height }}%;"></div>
                            @endforeach
                        @else
                            <!-- No data available -->
                            <div class="flex-1 bg-gradient-to-t from-slate-300 to-slate-200 rounded-t-lg" style="height: 20%;"></div>
                            <div class="flex-1 bg-gradient-to-t from-slate-300 to-slate-200 rounded-t-lg" style="height: 20%;"></div>
                            <div class="flex-1 bg-gradient-to-t from-slate-300 to-slate-200 rounded-t-lg" style="height: 20%;"></div>
                        @endif
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="flex gap-3">
                    <a href="{{ route('predictions.index') }}" class="btn-primary flex-1 inline-flex items-center justify-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                        </svg>
                        Accéder aux Prédictions
                    </a>
                    <button class="btn-secondary flex-1">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                        Rapport
                    </button>
                </div>
            </div>
        </div>

        <!-- CRITICAL ALERTS (1/3) -->
        <div class="card overflow-hidden">
            <div class="bg-gradient-to-r from-red-500 to-red-600 px-6 py-4">
                <h3 class="font-bold text-white flex items-center gap-2">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-2h2v2zm0-4h-2V7h2v6z"/>
                    </svg>
                    Alertes Critiques
                </h3>
            </div>

            <div class="divide-y divide-slate-200">
                @forelse($criticalAlerts as $alert)
                <div class="p-4 hover:bg-slate-50 transition-colors duration-200 group">
                    <div class="flex items-center gap-3">
                        <div @class([
                            'w-2.5 h-2.5 rounded-full flex-shrink-0',
                            'bg-red-500' => $alert->current_stock <= 2,
                            'bg-amber-500' => $alert->current_stock > 2 && $alert->current_stock <= 5,
                            'bg-blue-500' => $alert->current_stock > 5,
                        ])></div>
                        <div class="flex-1 min-w-0">
                            <p class="font-semibold text-slate-900 text-sm">{{ $alert->designation }}</p>
                            <p class="text-xs text-slate-600 mt-1">{{ $alert->current_stock }} unités restantes</p>
                        </div>
                    </div>
                </div>
                @empty
                <div class="p-4 text-center text-slate-500">
                    <p class="text-sm">Aucune alerte critique</p>
                </div>
                @endforelse

                <!-- View All -->
                <div class="p-4 text-center border-t border-slate-200">
                    <a href="#" class="text-sm font-semibold text-orange-600 hover:text-orange-700 transition-colors">Voir toutes les alertes →</a>
                </div>
            </div>
        </div>
    </div>

    <!-- BOTTOM ROW: RECENT MOVEMENTS + UPCOMING PREDICTIONS -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Recent Movements -->
        <div class="card overflow-hidden">
            <div class="px-8 py-6 border-b border-slate-200 bg-gradient-to-r from-blue-50 to-transparent">
                <h3 class="font-bold text-slate-900">Mouvements Récents</h3>
                <p class="text-sm text-slate-600 mt-1">Historique des 5 derniers mouvements</p>
            </div>
            <div class="divide-y divide-slate-200">
                @forelse($recentMovements as $movement)
                <div class="p-4 hover:bg-slate-50 transition-colors duration-200">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="font-semibold text-slate-900 text-sm">{{ $movement->article->designation ?? 'Article inconnu' }}</p>
                            <p class="text-xs text-slate-600 mt-1">
                                @if($movement->movement_type === 'entree')
                                    Entrée
                                @else
                                    Sortie
                                @endif
                                • {{ $movement->transaction_date->format('H:i') }}
                            </p>
                        </div>
                        <div class="text-right">
                            <p class="font-bold @if($movement->movement_type === 'entree') text-emerald-600 @else text-red-600 @endif text-sm">
                                @if($movement->movement_type === 'entree') + @else - @endif{{ $movement->quantity }}
                            </p>
                            <p class="text-xs text-slate-600">unités</p>
                        </div>
                    </div>
                </div>
                @empty
                <div class="p-4 text-center text-slate-500">
                    <p class="text-sm">Aucun mouvement récent</p>
                </div>
                @endforelse
            </div>
        </div>

        <!-- Upcoming Events -->
        <div class="card overflow-hidden">
            <div class="px-8 py-6 border-b border-slate-200 bg-gradient-to-r from-violet-50 to-transparent">
                <h3 class="font-bold text-slate-900">Événements à Venir</h3>
                <p class="text-sm text-slate-600 mt-1">Prédictions et rappels importants</p>
            </div>
            <div class="divide-y divide-slate-200">
                @forelse($activePredictions as $prediction)
                <div class="p-4 hover:bg-slate-50 transition-colors duration-200">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-lg bg-violet-100 flex items-center justify-center flex-shrink-0">
                            <svg class="w-5 h-5 text-violet-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9 5a4 4 0 100-8 4 4 0 000 8z"/>
                            </svg>
                        </div>
                        <div class="flex-1">
                            <p class="font-semibold text-slate-900 text-sm">{{ $prediction->article->designation ?? 'Article inconnu' }}</p>
                            <p class="text-xs text-slate-600">Prédiction • {{ $prediction->target_period->format('d/m') }}</p>
                            <p class="text-xs text-violet-600 font-semibold">{{ number_format($prediction->confidence_score, 1) }}% confiance</p>
                        </div>
                    </div>
                </div>
                @empty
                <div class="p-4 text-center text-slate-500">
                    <p class="text-sm">Aucun événement prévu</p>
                    <p class="text-xs mt-1">Les prédictions apparaîtront ici</p>
                </div>
                @endforelse
            </div>
        </div>
    </div>

<script>
    const serverTime = new Date(@json($pythonServiceStatus['timestamp']->format('Y-m-d\\TH:i:sP')));
    let currentTime = serverTime;

    function updateServiceTime() {
        currentTime = new Date(currentTime.getTime() + 1000);

        const hours = String(currentTime.getHours()).padStart(2, '0');
        const minutes = String(currentTime.getMinutes()).padStart(2, '0');
        const seconds = String(currentTime.getSeconds()).padStart(2, '0');
        const timeString = `${hours}:${minutes}:${seconds}`;

        const timeElement = document.getElementById('python-service-time');
        if (timeElement) {
            timeElement.textContent = timeString;
        }
    }

    updateServiceTime();
    setInterval(updateServiceTime, 1000);
</script>
@endsection
