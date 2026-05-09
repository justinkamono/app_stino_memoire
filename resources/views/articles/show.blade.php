@extends('layouts.app')

@section('page_title', 'Détails Article')
@section('page_description', 'Informations complètes de l\'article')

@section('content')
<div class="bg-gradient-to-br from-slate-900 via-slate-950 to-slate-900 text-white p-8">
    <!-- HEADER SECTION -->
    <div class="max-w-7xl mx-auto mb-8">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-4">
                <a href="{{ route('articles.index') }}" class="p-2 hover:bg-white/10 rounded-lg transition-colors">
                    <svg class="w-6 h-6 text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                    </svg>
                </a>
                <div>
                    <div class="flex items-center gap-3 mb-2">
                        <h1 class="text-3xl font-bold">{{ $article->item_code }}</h1>
                        <span class="px-3 py-1 rounded-full text-sm font-semibold
                            @if($article->category === 'A') bg-yellow-500/20 text-yellow-300 border border-yellow-500/30
                            @elseif($article->category === 'B') bg-gray-400/20 text-gray-300 border border-gray-500/30
                            @else bg-amber-700/20 text-amber-300 border border-amber-600/30
                            @endif">
                            {{ $article->category === 'A' ? '⭐ Catégorie A (Haute Valeur)' : ($article->category === 'B' ? '◆ Catégorie B (Valeur Moyenne)' : '● Catégorie C (Faible Valeur)') }}
                        </span>
                        @if($article->is_critical)
                        <span class="px-3 py-1 rounded-full text-sm font-semibold bg-red-500/20 text-red-300 border border-red-500/30 flex items-center gap-1">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></path></svg>
                            Critique
                        </span>
                        @endif
                    </div>
                    <p class="text-slate-400">{{ $article->designation }}</p>
                </div>
            </div>
            <div class="text-right">
                <p class="text-slate-500 text-sm mb-2">Dernière mise à jour</p>
                <p class="text-orange-400 font-semibold">{{ $article->updated_at->format('d/m/Y H:i') }}</p>
            </div>
        </div>
    </div>

    <!-- MAIN CONTENT GRID -->
    <div class="max-w-7xl mx-auto grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
        
        <!-- LEFT COLUMN: STATISTICS & INFO -->
        <div class="lg:col-span-2 space-y-6">
            <!-- QUICK STATS CARDS -->
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <!-- Stock Actuel -->
                <div class="group relative rounded-xl bg-gradient-to-br from-slate-800 to-slate-900 p-5 border border-slate-700 hover:border-orange-500/50 transition-all duration-300 overflow-hidden">
                    <div class="absolute inset-0 bg-gradient-to-br from-orange-500/0 to-orange-500/0 group-hover:from-orange-500/5 group-hover:to-orange-500/10 transition-all"></div>
                    <div class="relative">
                        <div class="flex items-center justify-between mb-3">
                            <p class="text-slate-400 text-sm font-semibold uppercase tracking-wide">Stock Actuel</p>
                            <svg class="w-5 h-5 text-orange-400 opacity-60" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M4 3a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V5a2 2 0 00-2-2H4zm12 12H4l4-8 3 6 2-4 3 6z"></path>
                            </svg>
                        </div>
                        <h3 class="text-2xl font-bold text-white">{{ number_format($article->current_stock) }}</h3>
                        <p class="text-slate-500 text-xs mt-2">unités en stock</p>
                    </div>
                </div>

                <!-- Prix Unitaire -->
                <div class="group relative rounded-xl bg-gradient-to-br from-slate-800 to-slate-900 p-5 border border-slate-700 hover:border-orange-500/50 transition-all duration-300 overflow-hidden">
                    <div class="absolute inset-0 bg-gradient-to-br from-orange-500/0 to-orange-500/0 group-hover:from-orange-500/5 group-hover:to-orange-500/10 transition-all"></div>
                    <div class="relative">
                        <div class="flex items-center justify-between mb-3">
                            <p class="text-slate-400 text-sm font-semibold uppercase tracking-wide">Prix Unitaire</p>
                            <svg class="w-5 h-5 text-orange-400 opacity-60" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M8.16 5.314l4.897-2.115a1 1 0 10-.869-1.812L5.435 4.566a1 1 0 101.027 1.748zm9.852-2.614a1 1 0 00-1.539 1.05l1.432 4.638a2 2 0 01-.118 1.783l-.066.165a2 2 0 01-1.853 1.073H6a1 1 0 100 2h13.847a4 4 0 003.706-2.145 3.632 3.632.0 00.236-1.566V2.686zM5 16a1 1 0 11-2 0 1 1 0 012 0z"></path>
                            </svg>
                        </div>
                        <h3 class="text-2xl font-bold text-white">{{ number_format($article->unit_price, 2) }} $</h3>
                        <p class="text-slate-500 text-xs mt-2">par unité</p>
                    </div>
                </div>

                <!-- Lead Time -->
                <div class="group relative rounded-xl bg-gradient-to-br from-slate-800 to-slate-900 p-5 border border-slate-700 hover:border-orange-500/50 transition-all duration-300 overflow-hidden">
                    <div class="absolute inset-0 bg-gradient-to-br from-orange-500/0 to-orange-500/0 group-hover:from-orange-500/5 group-hover:to-orange-500/10 transition-all"></div>
                    <div class="relative">
                        <div class="flex items-center justify-between mb-3">
                            <p class="text-slate-400 text-sm font-semibold uppercase tracking-wide">Délai Livraison</p>
                            <svg class="w-5 h-5 text-orange-400 opacity-60" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <h3 class="text-2xl font-bold text-white">{{ $article->lead_time_days }}</h3>
                        <p class="text-slate-500 text-xs mt-2">jours</p>
                    </div>
                </div>

                <!-- Nombre Mouvements -->
                <div class="group relative rounded-xl bg-gradient-to-br from-slate-800 to-slate-900 p-5 border border-slate-700 hover:border-orange-500/50 transition-all duration-300 overflow-hidden">
                    <div class="absolute inset-0 bg-gradient-to-br from-orange-500/0 to-orange-500/0 group-hover:from-orange-500/5 group-hover:to-orange-500/10 transition-all"></div>
                    <div class="relative">
                        <div class="flex items-center justify-between mb-3">
                            <p class="text-slate-400 text-sm font-semibold uppercase tracking-wide">Mouvements</p>
                            <svg class="w-5 h-5 text-orange-400 opacity-60" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path>
                            </svg>
                        </div>
                        <h3 class="text-2xl font-bold text-white">{{ $movements->count() }}</h3>
                        <p class="text-slate-500 text-xs mt-2">historiques</p>
                    </div>
                </div>

                <!-- Seuil de sécurité -->
                <div class="group relative rounded-xl bg-gradient-to-br from-slate-800 to-slate-900 p-5 border border-slate-700 hover:border-red-500/50 transition-all duration-300 overflow-hidden">
                    <div class="absolute inset-0 bg-gradient-to-br from-red-500/0 to-red-500/0 group-hover:from-red-500/5 group-hover:to-red-500/10 transition-all"></div>
                    <div class="relative">
                        <div class="flex items-center justify-between mb-3">
                            <p class="text-slate-400 text-sm font-semibold uppercase tracking-wide">Seuil de sécurité</p>
                            <svg class="w-5 h-5 text-red-400 opacity-60" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M5 11a1 1 0 011-1h8a1 1 0 110 2H6a1 1 0 01-1-1z" clip-rule="evenodd"/>
                            </svg>
                        </div>
                        <h3 class="text-2xl font-bold text-white">{{ number_format($article->safety_stock) }}</h3>
                        <p class="text-slate-500 text-xs mt-2">unités minimum</p>
                        @if($article->current_stock <= $article->safety_stock)
                            <p class="text-red-400 text-xs mt-3 font-semibold">Attention : stock critique ou rupture imminente</p>
                        @endif
                    </div>
                </div>
            </div>

            <!-- GRAPH CONTAINER -->
            <div class="relative rounded-xl bg-gradient-to-br from-slate-800 to-slate-900 p-6 border border-slate-700 overflow-hidden">
                <div class="absolute inset-0 bg-gradient-to-br from-orange-500/5 to-transparent pointer-events-none"></div>
                <div class="relative">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-semibold flex items-center gap-2">
                            <svg class="w-5 h-5 text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                            </svg>
                            Historique des Mouvements
                        </h3>
                        <span class="text-xs bg-orange-500/20 text-orange-300 px-2 py-1 rounded-lg border border-orange-500/30">60 jours</span>
                    </div>
                    <div class="h-72 bg-slate-900/50 rounded-lg border border-slate-700/50 flex items-center justify-center">
                        <div class="text-center">
                            <svg class="w-12 h-12 text-slate-600 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                            </svg>
                            <p class="text-slate-500 text-sm">Graphique Chart.js à intégrer</p>
                            <p class="text-slate-600 text-xs mt-1">Données stockées en base</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- MOVEMENTS TABLE -->
            <div class="relative rounded-xl bg-gradient-to-br from-slate-800 to-slate-900 p-6 border border-slate-700 overflow-hidden">
                <div class="absolute inset-0 bg-gradient-to-br from-orange-500/5 to-transparent pointer-events-none"></div>
                <div class="relative">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-semibold flex items-center gap-2">
                            <svg class="w-5 h-5 text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                            </svg>
                            Derniers Mouvements
                        </h3>
                        <span class="text-xs text-slate-500">{{ $movements->count() }} total</span>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead>
                                <tr class="border-b border-slate-700">
                                    <th class="text-left py-3 px-3 text-xs font-semibold text-slate-400 uppercase tracking-wider">Date</th>
                                    <th class="text-left py-3 px-3 text-xs font-semibold text-slate-400 uppercase tracking-wider">Référence</th>
                                    <th class="text-right py-3 px-3 text-xs font-semibold text-slate-400 uppercase tracking-wider">Quantité</th>
                                    <th class="text-right py-3 px-3 text-xs font-semibold text-slate-400 uppercase tracking-wider">Production</th>
                                    <th class="text-center py-3 px-3 text-xs font-semibold text-slate-400 uppercase tracking-wider">Type</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-700/50">
                                @forelse($movements->take(5) as $movement)
                                <tr class="hover:bg-white/5 transition-colors">
                                    <td class="py-3 px-3">
                                        <span class="text-sm font-medium">{{ $movement->transaction_date }}</span>
                                    </td>
                                    <td class="py-3 px-3">
                                        <span class="text-sm text-slate-400 font-mono">{{ $movement->reference_jde }}</span>
                                    </td>
                                    <td class="py-3 px-3 text-right">
                                        <span class="text-sm font-semibold">{{ $movement->movement_type === 'entree' ? '+' : '-' }}{{ $movement->quantity }} u</span>
                                    </td>
                                    <td class="py-3 px-3 text-right">
                                        <span class="text-sm text-slate-400">{{ $movement->production_tonnage ?? '-' }}</span>
                                    </td>
                                    <td class="py-3 px-3 text-center">
                                        @if($movement->movement_type === 'entree')
                                            <span class="inline-flex items-center gap-1 px-2 py-1 rounded-lg bg-green-500/20 text-green-300 border border-green-500/30 text-xs font-semibold">
                                                <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M12 7a1 1 0 110-2h5a1 1 0 011 1v5a1 1 0 11-2 0V9.414l-4.293 4.293a1 1 0 01-1.414-1.414L13.586 8H12z" clip-rule="evenodd"/></path></svg>
                                                Entrée
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1 px-2 py-1 rounded-lg bg-red-500/20 text-red-300 border border-red-500/30 text-xs font-semibold">
                                                <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M3 10a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1z" clip-rule="evenodd"/></path></svg>
                                                Sortie
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="py-6 text-center">
                                        <p class="text-slate-500 text-sm">Aucun mouvement disponible</p>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- RIGHT COLUMN: AI WIDGET (PIÈCE MAÎTRESSE) -->
        <div class="lg:col-span-1">
            <!-- AI PREDICTION WIDGET WITH GLOW EFFECT -->
            <div class="relative rounded-xl overflow-hidden">
                <!-- Background Glow -->
                <div class="absolute inset-0 bg-gradient-to-br from-orange-600/20 to-orange-900/10 rounded-xl blur-xl"></div>
                <div class="absolute -inset-0.5 bg-gradient-to-br from-orange-500/30 to-transparent rounded-xl opacity-0 group-hover:opacity-100 transition-opacity duration-300 blur-lg"></div>
                
                <!-- Main Widget -->
                <div class="relative bg-gradient-to-br from-slate-800 via-slate-900 to-slate-950 p-6 border border-orange-500/30 rounded-xl">
                    <!-- Decorative Corner -->
                    <div class="absolute top-0 right-0 w-20 h-20 bg-gradient-to-br from-orange-500/20 to-transparent rounded-bl-xl"></div>
                    <div class="absolute bottom-0 left-0 w-16 h-16 bg-gradient-to-tr from-orange-500/10 to-transparent rounded-tr-xl"></div>

                    <!-- Header -->
                    <div class="relative mb-6">
                        <div class="flex items-center gap-2 mb-2">
                            <svg class="w-5 h-5 text-orange-400" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M13 7H7v6h6V7z"></path>
                                <path fill-rule="evenodd" d="M7 2a1 1 0 012 0v1h2V2a1 1 0 112 0v1h2V2a1 1 0 112 0v1h2a2 2 0 012 2v2h1a1 1 0 110 2h-1v2h1a1 1 0 110 2h-1v2a2 2 0 01-2 2h-2v1a1 1 0 11-2 0v-1h-2v1a1 1 0 11-2 0v-1H7a2 2 0 01-2-2v-2H4a1 1 0 110-2h1V9H4a1 1 0 010-2h1V5a2 2 0 012-2h2V2zM9 5a1 1 0 00-1 1v8a1 1 0 001 1h2a1 1 0 001-1V6a1 1 0 00-1-1H9z" clip-rule="evenodd"></path>
                            </svg>
                            <h2 class="text-lg font-bold text-white">Analyse IA</h2>
                        </div>
                        <p class="text-xs text-slate-400">Optimisation de stock par ML</p>
                    </div>

                    @if($latestPrediction)
                        <!-- PREDICTION DISPLAY -->
                        <div class="space-y-5">
                            <!-- Confidence Score (Circular Gauge) -->
                            <div class="text-center py-4">
                                <div class="relative w-32 h-32 mx-auto mb-3">
                                    <!-- Circular Progress Background -->
                                    <svg class="w-full h-full transform -rotate-90" viewBox="0 0 120 120">
                                        <circle cx="60" cy="60" r="54" fill="none" stroke="currentColor" stroke-width="8" class="text-slate-700"/>
                                        <circle 
                                            cx="60" cy="60" r="54" fill="none" 
                                            stroke="url(#gradient)" stroke-width="8"
                                            stroke-dasharray="{{ (54 * 2 * 3.14159) * ($latestPrediction->confidence_score / 100) }} {{ 54 * 2 * 3.14159 }}"
                                            class="transition-all duration-1000"
                                        />
                                        <defs>
                                            <linearGradient id="gradient" x1="0%" y1="0%" x2="100%" y2="100%">
                                                <stop offset="0%" style="stop-color:#f97316;stop-opacity:1" />
                                                <stop offset="100%" style="stop-color:#ea580c;stop-opacity:1" />
                                            </linearGradient>
                                        </defs>
                                    </svg>
                                    <!-- Center Text -->
                                    <div class="absolute inset-0 flex flex-col items-center justify-center">
                                        <p class="text-3xl font-bold text-orange-400">{{ round($latestPrediction->confidence_score * 1) }}%</p>
                                        <p class="text-xs text-slate-500 mt-1">Confiance IA</p>
                                    </div>
                                </div>
                            </div>

                            <!-- Predicted Demand -->
                            <div class="bg-white/5 rounded-lg p-4 border border-orange-500/20">
                                <p class="text-xs text-slate-400 uppercase tracking-wide mb-2">Demande Prédite</p>
                                <p class="text-2xl font-bold text-orange-300">{{ (int) $latestPrediction->predicted_demand }} u</p>
                                <p class="text-xs text-slate-500 mt-2">Prochaine période (30j)</p>
                            </div>

                            <!-- Reorder Point -->
                            <div class="bg-white/5 rounded-lg p-4 border border-slate-700/50">
                                <p class="text-xs text-slate-400 uppercase tracking-wide mb-2">Point de Commande</p>
                                <p class="text-xl font-bold text-white">{{ (int) $latestPrediction->suggested_reorder_point }} u</p>
                                <p class="text-xs text-slate-500 mt-1">Calculé à partir de la demande prédite et du seuil IA.</p>
                            </div>

                            <!-- IA Safety Stock -->
                            <div class="bg-white/5 rounded-lg p-4 border border-slate-700/50">
                                <p class="text-xs text-slate-400 uppercase tracking-wide mb-2">Seuil de sécurité IA</p>
                                <p class="text-xl font-bold text-orange-300">{{ (int) $latestPrediction->predicted_safety_stock }} u</p>
                                <p class="text-xs text-slate-500 mt-1">Seuil calculé par le modèle.</p>
                            </div>

                            <!-- EOQ -->
                            <div class="bg-white/5 rounded-lg p-4 border border-slate-700/50">
                                <p class="text-xs text-slate-400 uppercase tracking-wide mb-2">Quantité Optimale</p>
                                <p class="text-xl font-bold text-white">{{ (int) $latestPrediction->suggested_eoq }} u</p>
                            </div>

                            <!-- Meta -->
                            <div class="text-xs text-slate-500 text-center pt-2 border-t border-slate-700">
                                Résultat: {{ $latestPrediction->prediction_date->format('d/m/Y H:i') }}
                            </div>

                            <!-- Re-analyze Button -->
                            <form action="{{ route('articles.predict', $article) }}" method="POST" class="pt-2">
                                @csrf
                                <button type="submit" class="w-full flex items-center justify-center gap-2 px-4 py-3 rounded-lg bg-gradient-to-r from-orange-500 to-orange-600 hover:from-orange-600 hover:to-orange-700 text-white font-semibold transition-all duration-300 group">
                                    <svg class="w-4 h-4 group-hover:rotate-180 transition-transform duration-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                                    </svg>
                                    Réanalyser
                                </button>
                            </form>
                        </div>
                    @else
                        <!-- NO PREDICTION DISPLAY -->
                        <div class="space-y-4">
                            <div class="bg-yellow-500/20 border border-yellow-500/30 rounded-lg p-4 text-center">
                                <svg class="w-8 h-8 text-yellow-400 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4v2m0 4v2"></path>
                                </svg>
                                <p class="text-sm text-yellow-200 font-semibold">En attente d'analyse IA</p>
                                <p class="text-xs text-yellow-300/80 mt-1">
                                    @if($movements->count() < 5)
                                        Requires {{ 5 - $movements->count() }} more movements
                                    @else
                                        Cliquez pour analyser
                                    @endif
                                </p>
                            </div>

                            @if($movements->count() < 5)
                                <div class="bg-slate-900/50 rounded-lg p-4 border border-slate-700/50 text-center">
                                    <svg class="w-8 h-8 text-slate-600 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                    <p class="text-xs text-slate-500 font-semibold">Mouvements: <span class="text-orange-400">{{ $movements->count() }}/5</span></p>
                                    <p class="text-xs text-slate-600 mt-1">Ajoutez {{ 5 - $movements->count() }} mouvements supplémentaires</p>

                                    <!-- Progress Bar -->
                                    <div class="mt-3 bg-slate-800 rounded-full h-2 overflow-hidden">
                                        <div class="bg-gradient-to-r from-orange-500 to-orange-400 h-full rounded-full transition-all duration-300" style="width: {{ ($movements->count() / 5) * 100 }}%"></div>
                                    </div>
                                </div>
                            @else
                                <form action="{{ route('articles.predict', $article) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="w-full flex items-center justify-center gap-2 px-4 py-3 rounded-lg bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white font-semibold transition-all duration-300 group">
                                        <svg class="w-5 h-5 group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9 5a4 4 0 100-8 4 4 0 000 8z"></path>
                                        </svg>
                                        Lancer l'Analyse IA
                                    </button>
                                </form>
                            @endif
                        </div>
                    @endif
                </div>
            </div>

            <!-- QUICK ACTIONS -->
            <div class="mt-6 space-y-3">
                <a href="{{ route('articles.edit', $article) }}" class="flex items-center justify-center gap-2 w-full px-4 py-2 rounded-lg bg-slate-800 hover:bg-slate-700 text-slate-200 font-semibold transition-colors border border-slate-700">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                    </svg>
                    Modifier
                </a>
                <form action="{{ route('articles.destroy', $article) }}" method="POST" class="w-full">
                    @csrf
                    @method('DELETE')
                    <button type="submit" onclick="return confirm('Êtes-vous sûr ?')" class="flex items-center justify-center gap-2 w-full px-4 py-2 rounded-lg bg-red-900/30 hover:bg-red-800/40 text-red-300 font-semibold transition-colors border border-red-800/50">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                        </svg>
                        Supprimer
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<style>
    @keyframes glow {
        0%, 100% { box-shadow: 0 0 20px rgba(249, 115, 22, 0.3); }
        50% { box-shadow: 0 0 30px rgba(249, 115, 22, 0.5); }
    }
    
    .glow-orange {
        animation: glow 3s ease-in-out infinite;
    }
</style>
@endsection
