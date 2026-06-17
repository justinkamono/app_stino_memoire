@extends('layouts.app')

@section('page_title', 'Intelligence Supply Chain - Optimine 243')
@section('page_description', 'Vue d\'ensemble de votre gestion de stocks minière')

@section('content')
<!-- Importation d'ApexCharts pour le Masterpiece -->
<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>

<!-- Injection de polices premium -->
<style>
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap');
    
    body {
        font-family: 'Inter', sans-serif;
        /* Un fond subtil pour faire ressortir le glassmorphism */
        background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
    }

    /* Utilitaires Glassmorphism */
    .glass-card {
        background: rgba(255, 255, 255, 0.75);
        backdrop-filter: blur(16px);
        -webkit-backdrop-filter: blur(16px);
        border: 1px solid rgba(255, 255, 255, 0.4);
        box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.05), 0 8px 10px -6px rgba(0, 0, 0, 0.01);
        border-radius: 1.5rem;
    }
    
    .glass-panel {
        background: rgba(255, 255, 255, 0.90);
        backdrop-filter: blur(20px);
        border: 1px solid rgba(255, 255, 255, 0.5);
        border-radius: 1.5rem;
    }

    .gradient-text {
        background: linear-gradient(to right, #0f172a, #334155);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }
</style>

<div class="space-y-8 pb-12 animate-fade-in">

    <!-- HEADER / HERO SECTION -->
    <div class="mb-10 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight mb-2">Vision Globale Supply Chain</h1>
            <p class="text-slate-500 font-medium">Optimisation par Intelligence Artificielle &bull; JDE Extracts</p>
        </div>
        <div>
            <a href="{{ route('dashboard.export_stocks') }}" class="inline-flex items-center justify-center px-5 py-2.5 text-sm font-medium text-white transition-all duration-300 bg-gradient-to-r from-indigo-600 to-blue-500 border border-transparent rounded-xl shadow-lg hover:shadow-xl hover:-translate-y-0.5 hover:from-indigo-700 hover:to-blue-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                <svg class="w-5 h-5 mr-2 -ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                Télécharger Rapport Excel
            </a>
        </div>
    </div>

    <!-- BIG KPIs (Hero Section) -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

        <!-- KPI 2 : Ruptures Critiques -->
        <!-- Variables Laravel injectées : $urgentRuptures -->
        <div class="glass-card p-6 relative overflow-hidden group border-b-4 border-b-red-500">
            <div class="absolute -right-6 -top-6 w-24 h-24 bg-red-500/10 rounded-full blur-2xl group-hover:bg-red-500/20 transition-all"></div>
            <div class="flex justify-between items-start mb-4">
                <div class="p-3 bg-red-50 text-red-600 rounded-xl">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                </div>
                <span class="px-2.5 py-1 text-xs font-bold bg-red-100 text-red-800 rounded-full animate-pulse shadow-sm">Critique</span>
            </div>
            <p class="text-sm font-semibold text-slate-500 uppercase tracking-wider mb-1">Ruptures de Stock</p>
            <h3 class="text-3xl font-bold text-red-600">{{ number_format($urgentRuptures, 0, ',', ' ') }} <span class="text-lg text-red-400 font-medium">articles</span></h3>
        </div>

        <!-- KPI 3 : Articles Sains -->
        <!-- Variables Laravel injectées : $activeHealthy -->
        <div class="glass-card p-6 relative overflow-hidden group border-b-4 border-b-emerald-500">
            <div class="absolute -right-6 -top-6 w-24 h-24 bg-emerald-500/10 rounded-full blur-2xl group-hover:bg-emerald-500/20 transition-all"></div>
            <div class="flex justify-between items-start mb-4">
                <div class="p-3 bg-emerald-50 text-emerald-600 rounded-xl">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <span class="px-2.5 py-1 text-xs font-bold bg-emerald-100 text-emerald-800 rounded-full shadow-sm">Stable</span>
            </div>
            <p class="text-sm font-semibold text-slate-500 uppercase tracking-wider mb-1">Stock Sain</p>
            <h3 class="text-3xl font-bold text-emerald-600">{{ number_format($activeHealthy, 0, ',', ' ') }} <span class="text-lg text-emerald-400 font-medium">articles</span></h3>
        </div>

    </div>

    <!-- THE MASTERPIECE CHART -->
    @if(auth()->check() && auth()->user()->role === 'admin' && isset($warehousesStats) && count($warehousesStats) > 0)
    <div class="mt-8">
        <h2 class="text-2xl font-bold text-slate-800 mb-1">Répartition Santé par Magasin</h2>
        <p class="text-sm text-slate-500 mb-6">Vue comparative de l'état des stocks pour chaque entrepôt.</p>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($warehousesStats as $wName => $stats)
            <div class="glass-panel p-1 shadow-xl">
                <div class="bg-white rounded-[1.4rem] p-4">
                    <h3 class="text-lg font-bold text-slate-800 text-center mb-2">{{ $wName }}</h3>
                    <p class="text-xs text-center text-slate-500 mb-4">{{ number_format($stats['total'], 0, ',', ' ') }} articles au total</p>
                    <div id="donutChart_{{ $loop->index }}" class="w-full h-[300px] flex justify-center"></div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @else
    <div class="glass-panel p-1 shadow-2xl mt-8">
        <div class="bg-white rounded-[1.4rem] p-6">
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-6">
                <div>
                    <h2 class="text-2xl font-bold text-slate-800 mb-1">Répartition Santé du Catalogue</h2>
                    <p class="text-sm text-slate-500">Analyse globale de l'état des stocks selon les prédictions IA et seuils ROP.</p>
                </div>
            </div>
            <!-- Conteneur ApexCharts -->
            <div id="donutChart" class="w-full h-[400px] flex justify-center"></div>
        </div>
    </div>
    @endif

    <!-- TOP 5 URGENCES -->
    <!-- Variables Laravel injectées : $topUrgentArticles -->
    <div class="mt-8">
        <h2 class="text-xl font-bold text-slate-800 mb-4 flex items-center gap-2">
            <svg class="w-6 h-6 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            Top 5 Urgences (Call to Action)
        </h2>
        <div class="glass-panel overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50/50 border-b border-slate-200">
                            <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-wider">Article</th>
                            <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-wider">Statut</th>
                            <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-wider text-right">Stock Actuel</th>
                            <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-wider text-right">ROP (Seuil)</th>
                            <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-wider text-center">Action Recommandée</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($topUrgentArticles->take(5) as $article)
                        <tr class="hover:bg-slate-50/50 transition-colors group">
                            <td class="px-6 py-4">
                                <p class="text-sm font-bold text-slate-900">{{ $article->article_code }}</p>
                                <p class="text-xs text-slate-500 mt-0.5 truncate max-w-xs" title="{{ $article->designation }}">{{ $article->designation }}</p>
                            </td>
                            <td class="px-6 py-4">
                                @if($article->stock_on_hand <= 0)
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-red-100 text-red-800">
                                        Rupture
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-amber-100 text-amber-800">
                                        Critique
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-right">
                                <span class="text-lg font-bold @if($article->stock_on_hand <= 0) text-red-600 @else text-amber-600 @endif">
                                    {{ number_format($article->stock_on_hand, 0) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <span class="text-sm font-medium text-slate-600">{{ number_format($article->calculated_reorder_point, 0) }}</span>
                            </td>
                            <td class="px-6 py-4 text-center">
                                @php
                                    $missingToRop = max(0, $article->calculated_reorder_point - $article->stock_on_hand);
                                    $recommendedOrder = max($article->calculated_eoq, $missingToRop);
                                    if ($recommendedOrder <= 0) {
                                        $recommendedOrder = $article->avg_monthly_consumption > 0 ? $article->avg_monthly_consumption : 1;
                                    }
                                @endphp
                                <button class="inline-flex justify-center items-center gap-2 w-full px-4 py-2 bg-gradient-to-r from-emerald-500 to-emerald-600 hover:from-emerald-600 hover:to-emerald-700 text-white text-sm font-bold rounded-xl shadow-lg shadow-emerald-500/30 transform hover:-translate-y-0.5 transition-all focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                                    Commander {{ number_format($recommendedOrder, 0, ',', ' ') }} unités
                                </button>
                            </td>
                        </tr>
                        @endforeach
                        
                        @if($topUrgentArticles->isEmpty())
                        <tr>
                            <td colspan="5" class="px-6 py-8 text-center text-slate-500">
                                <div class="flex flex-col items-center justify-center">
                                    <div class="w-12 h-12 bg-emerald-100 text-emerald-500 rounded-full flex items-center justify-center mb-3">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                    </div>
                                    <p class="font-medium text-slate-900">Aucune urgence détectée</p>
                                    <p class="text-sm">Tous vos stocks sont sains.</p>
                                </div>
                            </td>
                        </tr>
                        @endif
                    </tbody>
                    </tbody>
                </table>
                @if($topUrgentArticles->isNotEmpty())
                <div class="bg-slate-50 border-t border-slate-200 px-6 py-3 text-center">
                    <a href="{{ route('stocks.index', ['filter' => 'urgent']) }}" class="text-sm font-semibold text-emerald-600 hover:text-emerald-700">Voir toutes les ruptures ({{ $urgentRuptures }}) &rarr;</a>
                </div>
                @endif
            </div>
        </div>
    </div>

    <!-- GRILLES SECONDAIRES (Sous ROP, Inactifs, Morts) -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mt-8">
        
        <!-- SOUS ROP -->
        <div>
            <h3 class="text-lg font-bold text-slate-800 mb-3 flex items-center gap-2">
                <span class="w-3 h-3 rounded-full bg-amber-500"></span> Sous ROP
            </h3>
            <div class="glass-panel overflow-hidden">
                <table class="w-full text-left border-collapse">
                    <tbody class="divide-y divide-slate-100">
                        @forelse($topUnderRop as $article)
                        <tr class="hover:bg-slate-50 transition-colors">
                            <td class="px-4 py-3">
                                <p class="text-sm font-bold text-slate-900">{{ $article->article_code }}</p>
                                <p class="text-xs text-slate-500 truncate max-w-[150px]">{{ $article->designation }}</p>
                            </td>
                            <td class="px-4 py-3 text-right">
                                <span class="text-sm font-bold text-amber-600">{{ number_format($article->stock_on_hand, 0) }}</span>
                                <span class="text-xs text-slate-400 block">ROP: {{ number_format($article->calculated_reorder_point, 0) }}</span>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="2" class="px-4 py-6 text-center text-xs text-slate-500">Aucun article sous ROP</td></tr>
                        @endforelse
                    </tbody>
                </table>
                <div class="bg-slate-50 border-t border-slate-200 px-4 py-2 text-center">
                    <a href="{{ route('stocks.index', ['filter' => 'under_rop']) }}" class="text-xs font-semibold text-amber-600 hover:text-amber-700">Voir tout ({{ $underRop }})</a>
                </div>
            </div>
        </div>

        <!-- INACTIFS -->
        <div>
            <h3 class="text-lg font-bold text-slate-800 mb-3 flex items-center gap-2">
                <span class="w-3 h-3 rounded-full bg-slate-400"></span> Inactifs
            </h3>
            <div class="glass-panel overflow-hidden">
                <table class="w-full text-left border-collapse">
                    <tbody class="divide-y divide-slate-100">
                        @forelse($topInactive as $article)
                        <tr class="hover:bg-slate-50 transition-colors">
                            <td class="px-4 py-3">
                                <p class="text-sm font-bold text-slate-900">{{ $article->article_code }}</p>
                                <p class="text-xs text-slate-500 truncate max-w-[150px]">{{ $article->designation }}</p>
                            </td>
                            <td class="px-4 py-3 text-right">
                                <span class="text-sm font-bold text-slate-500">Stock: 0</span>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="2" class="px-4 py-6 text-center text-xs text-slate-500">Aucun article inactif</td></tr>
                        @endforelse
                    </tbody>
                </table>
                <div class="bg-slate-50 border-t border-slate-200 px-4 py-2 text-center">
                    <a href="{{ route('stocks.index', ['filter' => 'inactive']) }}" class="text-xs font-semibold text-slate-600 hover:text-slate-700">Voir tout ({{ $inactiveCount }})</a>
                </div>
            </div>
        </div>

        <!-- MORTS -->
        <div>
            <h3 class="text-lg font-bold text-slate-800 mb-3 flex items-center gap-2">
                <span class="w-3 h-3 rounded-full bg-slate-600"></span> Stocks Morts
            </h3>
            <div class="glass-panel overflow-hidden">
                <table class="w-full text-left border-collapse">
                    <tbody class="divide-y divide-slate-100">
                        @forelse($topDead as $article)
                        <tr class="hover:bg-slate-50 transition-colors">
                            <td class="px-4 py-3">
                                <p class="text-sm font-bold text-slate-900">{{ $article->article_code }}</p>
                                <p class="text-xs text-slate-500 truncate max-w-[150px]">{{ $article->designation }}</p>
                            </td>
                            <td class="px-4 py-3 text-right">
                                <span class="text-sm font-bold text-slate-700">{{ number_format($article->stock_on_hand, 0) }}</span>
                                <span class="text-xs text-slate-400 block">Gaspillage</span>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="2" class="px-4 py-6 text-center text-xs text-slate-500">Aucun stock mort</td></tr>
                        @endforelse
                    </tbody>
                </table>
                <div class="bg-slate-50 border-t border-slate-200 px-4 py-2 text-center">
                    <a href="{{ route('stocks.index', ['filter' => 'dead']) }}" class="text-xs font-semibold text-slate-700 hover:text-slate-800">Voir tout ({{ $deadStockCount }})</a>
                </div>
            </div>
        </div>

    </div>
</div>

<!-- SCRIPTS POUR LE GRAPHIQUE CIRCULAIRE -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        
        const commonOptions = {
            labels: ['Sains', 'Sous ROP', 'Ruptures', 'Inactifs', 'Morts'],
            colors: ['#10b981', '#f59e0b', '#ef4444', '#94a3b8', '#64748b'],
            dataLabels: { enabled: false },
            stroke: { width: 0 },
            tooltip: {
                theme: 'light',
                y: { formatter: function (val) { return val + " articles"; } }
            },
            chart: {
                type: 'donut',
                fontFamily: 'Inter, sans-serif',
                animations: {
                    enabled: true,
                    easing: 'easeinout',
                    speed: 800,
                    dynamicAnimation: { enabled: true, speed: 350 }
                },
                events: {
                    dataPointSelection: function(event, chartContext, config) {
                        const filterMap = ['healthy', 'under_rop', 'urgent', 'inactive', 'dead'];
                        const selectedFilter = filterMap[config.dataPointIndex];
                        if (selectedFilter) {
                            window.location.href = "{{ route('stocks.index') }}?filter=" + selectedFilter;
                        }
                    }
                }
            }
        };

        @if(auth()->check() && auth()->user()->role === 'admin' && isset($warehousesStats) && count($warehousesStats) > 0)
            @foreach($warehousesStats as $wName => $stats)
            (function() {
                const options = Object.assign({}, commonOptions, {
                    series: [
                        {{ $stats['healthy'] }},
                        {{ $stats['under_rop'] }},
                        {{ $stats['urgent'] }},
                        {{ $stats['inactive'] }},
                        {{ $stats['dead'] }}
                    ],
                    legend: { position: 'bottom', fontSize: '12px' },
                    chart: { ...commonOptions.chart, height: 300 },
                    plotOptions: {
                        pie: {
                            donut: {
                                size: '65%',
                                labels: {
                                    show: true,
                                    name: { show: true, fontSize: '12px' },
                                    value: { show: true, fontSize: '20px', fontWeight: 700 },
                                    total: {
                                        show: true, showAlways: true, label: 'Total',
                                        formatter: function (w) {
                                            return w.globals.seriesTotals.reduce((a, b) => a + b, 0);
                                        }
                                    }
                                }
                            }
                        }
                    }
                });
                const chart = new ApexCharts(document.querySelector("#donutChart_{{ $loop->index }}"), options);
                chart.render();
            })();
            @endforeach
        @else
            const options = Object.assign({}, commonOptions, {
                series: [
                    {{ $activeHealthy }},
                    {{ $underRop }},
                    {{ $urgentRuptures }},
                    {{ $inactiveCount }},
                    {{ $deadStockCount }}
                ],
                legend: {
                    position: 'right',
                    offsetY: 50,
                    fontSize: '14px',
                    formatter: function(seriesName, opts) {
                        return seriesName + " : " + opts.w.globals.seriesTotals[opts.seriesIndex] + " articles";
                    },
                    markers: { width: 12, height: 12, radius: 12 },
                    itemMargin: { horizontal: 0, vertical: 8 }
                },
                chart: { ...commonOptions.chart, height: 400 },
                plotOptions: {
                    pie: {
                        donut: {
                            size: '70%',
                            labels: {
                                show: true,
                                name: { show: true, fontSize: '14px', color: '#64748b' },
                                value: {
                                    show: true, fontSize: '32px', fontWeight: 700, color: '#0f172a',
                                    formatter: function (val) { return val + " ref."; }
                                },
                                total: {
                                    show: true, showAlways: true, label: 'Articles', fontSize: '14px', color: '#64748b',
                                    formatter: function (w) {
                                        return w.globals.seriesTotals.reduce((a, b) => a + b, 0);
                                    }
                                }
                            }
                        }
                    }
                }
            });

            const chart = new ApexCharts(document.querySelector("#donutChart"), options);
            chart.render();
        @endif
    });
</script>
@endsection