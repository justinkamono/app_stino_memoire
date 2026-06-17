@extends('layouts.app')

@section('page_title', 'Catalogue Stock JDE')
@section('page_description', 'Stocks Kamoa · recommandations Optimine 243')

@section('content')
<div class="space-y-5">

    {{-- ── Fil d'ariane ── --}}
    <nav class="text-sm text-slate-500" aria-label="Fil d'Ariane">
        <ol class="flex items-center gap-2">
            <li><a href="{{ route('dashboard') }}" class="hover:text-orange-600 font-medium transition-colors">Dashboard</a></li>
            <li><span class="text-slate-300">/</span></li>
            <li class="font-semibold text-slate-900">Stocks JDE</li>
        </ol>
    </nav>

    {{-- ── KPI Cards ── --}}
    <div class="grid grid-cols-2 lg:grid-cols-3 gap-4">

        {{-- Références --}}
        <div class="card p-5 group hover:scale-[1.02] transition-transform duration-200">
            <div class="flex items-start justify-between mb-3">
                <div class="w-11 h-11 rounded-xl bg-orange-100 flex items-center justify-center group-hover:bg-orange-200 transition-colors">
                    <svg class="w-5 h-5 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                    </svg>
                </div>
                <span class="text-xs font-bold text-slate-400 uppercase tracking-widest">Total</span>
            </div>
            <p class="text-3xl font-bold text-slate-900 mb-0.5">{{ number_format($stocks->total()) }}</p>
            <p class="text-xs text-slate-500 font-medium">Références JDE</p>
        </div>

        {{-- Alertes rupture --}}
        <div class="card p-5 group hover:scale-[1.02] transition-transform duration-200 {{ $alertCount > 0 ? 'border-red-200 bg-red-50/40' : '' }}">
            <div class="flex items-start justify-between mb-3">
                <div class="w-11 h-11 rounded-xl {{ $alertCount > 0 ? 'bg-red-100' : 'bg-slate-100' }} flex items-center justify-center transition-colors">
                    <svg class="w-5 h-5 {{ $alertCount > 0 ? 'text-red-600' : 'text-slate-400' }}" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                    </svg>
                </div>
                <span class="text-xs font-bold text-slate-400 uppercase tracking-widest">Urgence</span>
            </div>
            <p class="text-3xl font-bold {{ $alertCount > 0 ? 'text-red-700' : 'text-slate-900' }} mb-0.5">{{ $alertCount }}</p>
            <p class="text-xs text-slate-500 font-medium">Alertes rupture</p>
        </div>

        {{-- Précision IA --}}
        <div class="card p-5 group hover:scale-[1.02] transition-all duration-300 relative overflow-hidden flex flex-col justify-between">
            <!-- Arrière-plan décoratif (subtil) -->
            <div class="absolute -right-6 -top-6 w-24 h-24 bg-gradient-to-br from-violet-100 to-fuchsia-100 rounded-full blur-2xl opacity-60 group-hover:opacity-100 transition-opacity"></div>
            
            <div class="relative z-10 flex items-start justify-between mb-4">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-violet-500 to-fuchsia-600 shadow-md flex items-center justify-center transform group-hover:-rotate-3 transition-transform">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/>
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-sm font-bold text-slate-800">Modèle IA</h3>
                        <p class="text-xs text-slate-500 font-medium">Optimine 243</p>
                    </div>
                </div>
                <div class="flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-emerald-50 border border-emerald-100">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                    <span class="text-[10px] font-bold text-emerald-700 uppercase tracking-wider">Actif</span>
                </div>
            </div>

            <div class="relative z-10 mt-auto">
                <div class="flex items-end justify-between mb-2">
                    <div>
                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1">Précision globale</p>
                        <div class="flex items-baseline gap-1">
                            <span class="text-3xl font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-violet-600 to-fuchsia-600">
                                {{ str_replace('%%', '%', config('services.python_ia.model_accuracy', '91.17')) }}%
                            </span>
                        </div>
                    </div>
                    <div class="text-right">
                        <p class="text-xs font-semibold text-emerald-600 flex items-center justify-end gap-1">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
                            Performant
                        </p>
                    </div>
                </div>
                
                <div class="w-full bg-slate-100 rounded-full h-1.5 mb-1 overflow-hidden">
                    <div class="bg-gradient-to-r from-violet-500 to-fuchsia-500 h-1.5 rounded-full transition-all duration-1000" style="width: {{ str_replace('%%', '', config('services.python_ia.model_accuracy', '91.17')) }}%"></div>
                </div>
                <p class="text-[10px] text-slate-400 text-right">Basé sur les données JDE</p>
            </div>
        </div>
    </div>

    {{-- ── Panneau Import IA ── --}}
    {{-- (conservé tel quel - voir le HTML ci-dessus) --}}

    {{-- ══════════════════════════════════════════════════════
         PANNEAU IMPORT IA — thème application (blanc / orange)
    ══════════════════════════════════════════════════════ --}}
    <div class="card p-6 mb-8">

        {{-- Header --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-5">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-orange-100 flex items-center justify-center">
                    <svg class="w-5 h-5 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.347.347A3.5 3.5 0 0114.5 19H10a3.5 3.5 0 01-2.475-1.025l-.346-.347z"/>
                    </svg>
                </div>
                <div>
                    <h3 class="text-slate-900 font-bold text-sm">Analyse IA — Optimine 243</h3>
                    <p class="text-slate-500 text-xs">Importez votre extraction JDE pour lancer les prédictions</p>
                </div>
            </div>

            {{-- Formulaire upload --}}
            <form id="jdeImportForm" action="{{ route('imports.process') }}" method="POST"
                  enctype="multipart/form-data" class="flex items-center gap-3">
                @csrf
                <label for="jde_file"
                       class="flex items-center gap-2 px-4 py-2 rounded-xl text-xs font-semibold cursor-pointer
                              border border-slate-200 bg-slate-50 text-slate-600 hover:bg-orange-50
                              hover:border-orange-300 hover:text-orange-700 transition-all duration-200">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
                    </svg>
                    <span id="fileLabel">Choisir un fichier CSV</span>
                    <input type="file" name="jde_file" id="jde_file" accept=".csv,.txt" class="hidden">
                </label>
                <button type="submit" id="importSubmitBtn" class="btn-primary text-xs px-5 py-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M13 10V3L4 14h7v7l9-11h-7z"/>
                    </svg>
                    Lancer l'Analyse IA
                </button>
            </form>

            <form action="{{ route('stocks.clear') }}" method="POST" onsubmit="return confirm('Voulez-vous vraiment vider tout le catalogue et supprimer toutes les prédictions ? Cette action est irréversible.');">
                @csrf
                <button type="submit" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-xs font-semibold
                               bg-red-50 text-red-700 border border-red-200
                               hover:bg-red-100 hover:border-red-300 transition-all duration-200">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                    </svg>
                    Vider le catalogue
                </button>
            </form>
        </div>

        {{-- ══ PANNEAU DE PROGRESSION ══ --}}
        <div id="ia-progress-panel" class="{{ $activeJob ? '' : 'hidden' }}">

            {{-- Séparateur --}}
            <div class="border-t border-slate-100 mb-4"></div>

            {{-- Phase upload --}}
            <div id="upload-phase" class="hidden mb-4">
                <div class="flex items-center justify-between mb-1.5">
                    <span class="text-xs font-semibold text-slate-600 flex items-center gap-2">
                        <svg class="w-3.5 h-3.5 animate-spin text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                        </svg>
                        Transfert du fichier…
                    </span>
                    <span id="upload-pct" class="text-xs font-bold text-orange-600">0%</span>
                </div>
                <div class="h-1.5 bg-slate-100 rounded-full">
                    <div id="upload-bar" class="h-1.5 rounded-full transition-all duration-300 bg-gradient-to-r from-orange-400 to-orange-500" style="width:0%"></div>
                </div>
            </div>

            {{-- Barre principale IA --}}
            <div id="ai-phase">
                <div class="flex items-center justify-between mb-1.5">
                    <span class="text-xs font-semibold text-slate-700 flex items-center gap-1.5" id="ai-label">
                        @if($activeJob)
                            @if($activeJob->status === 'queued')
                                <span class="inline-block w-2 h-2 rounded-full bg-amber-400 animate-pulse"></span>
                                En file d'attente — démarrage imminent…
                            @else
                                <span class="inline-block w-2 h-2 rounded-full bg-orange-500 animate-pulse"></span>
                                Analyse IA en cours…
                            @endif
                        @else
                            <span class="inline-block w-2 h-2 rounded-full bg-orange-500 animate-pulse"></span>
                            Analyse IA en cours…
                        @endif
                    </span>
                    <div class="flex items-center gap-3">
                        <span class="text-xs text-slate-400 font-medium" id="ai-eta"></span>
                        <span class="text-base font-bold text-orange-600" id="ai-pct">
                            {{ $activeJob ? ($activeJob->progress_percent ?? 0) : 0 }}%
                        </span>
                    </div>
                </div>

                {{-- Barre de progression orange avec shimmer --}}
                <div class="relative h-4 bg-slate-100 rounded-full overflow-hidden mb-4 border border-slate-200">
                    {{-- Shimmer --}}
                    <div id="progress-shimmer"
                         class="{{ ($activeJob && $activeJob->status !== 'completed') ? '' : 'hidden' }} absolute inset-0 rounded-full pointer-events-none"
                         style="background: linear-gradient(90deg, transparent 0%, rgba(255,255,255,0.6) 50%, transparent 100%);
                                background-size: 200% 100%;
                                animation: shimmer 1.8s ease-in-out infinite;">
                    </div>
                    {{-- Barre --}}
                    <div id="ai-bar"
                         class="h-4 rounded-full transition-all duration-700 relative flex items-center justify-end pr-2"
                         style="width: {{ $activeJob ? ($activeJob->progress_percent ?? 0) : 0 }}%;
                                background: linear-gradient(90deg, #f97316, #ea580c);
                                box-shadow: 0 0 12px rgba(249,115,22,0.4);">
                        <span class="text-white text-xs font-bold leading-none" id="ai-bar-pct">
                            {{ $activeJob && ($activeJob->progress_percent ?? 0) > 8 ? ($activeJob->progress_percent ?? 0).'%' : '' }}
                        </span>
                    </div>
                </div>

                {{-- Stats 4 colonnes --}}
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 mb-3">
                    <div class="bg-orange-50 border border-orange-100 rounded-xl p-3 text-center">
                        <p class="text-orange-500 text-xs font-medium mb-0.5">Traités</p>
                        <p class="text-slate-900 font-bold text-lg leading-tight" id="stat-processed">
                            {{ $activeJob ? number_format($activeJob->processed_rows ?? 0) : '0' }}
                        </p>
                    </div>
                    <div class="bg-slate-50 border border-slate-100 rounded-xl p-3 text-center">
                        <p class="text-slate-500 text-xs font-medium mb-0.5">Total</p>
                        <p class="text-slate-900 font-bold text-lg leading-tight" id="stat-total">
                            {{ $activeJob && $activeJob->total_rows > 0 ? number_format($activeJob->total_rows) : '—' }}
                        </p>
                    </div>
                    <div class="bg-emerald-50 border border-emerald-100 rounded-xl p-3 text-center">
                        <p class="text-emerald-600 text-xs font-medium mb-0.5">Mis à jour</p>
                        <p class="text-emerald-700 font-bold text-lg leading-tight" id="stat-updated">
                            {{ $activeJob ? number_format($activeJob->rows_analyzed ?? 0) : '0' }}
                        </p>
                    </div>
                    <div class="bg-slate-50 border border-slate-100 rounded-xl p-3 text-center">
                        <p class="text-slate-500 text-xs font-medium mb-0.5">Lots / Flask</p>
                        <p class="text-slate-900 font-bold text-lg leading-tight" id="stat-lots">
                            @if($activeJob && $activeJob->total_rows > 0)
                                {{ ceil(($activeJob->processed_rows ?? 0) / 500) }}/{{ ceil($activeJob->total_rows / 500) }}
                            @else —
                            @endif
                        </p>
                    </div>
                </div>

                {{-- Pied : fichier + badge statut --}}
                <div class="flex items-center gap-2" id="filename-row"
                     @if(!$activeJob) style="display:none" @endif>
                    <svg class="w-3.5 h-3.5 text-slate-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    <span class="text-slate-500 text-xs font-mono truncate" id="stat-filename">
                        {{ $activeJob ? $activeJob->file_name : '' }}
                    </span>
                    <span class="ml-auto flex-shrink-0 text-xs font-semibold px-2.5 py-0.5 rounded-full" id="stat-status"
                          @if($activeJob)
                              @if($activeJob->status === 'queued')
                                  style="background:#fef3c7; color:#92400e"
                              @else
                                  style="background:#fff7ed; color:#c2410c"
                              @endif
                          @else
                              style="background:#fff7ed; color:#c2410c"
                          @endif>
                        {{ $activeJob ? ($activeJob->status === 'queued' ? '⏳ En attente' : '⚡ En cours') : '⚡ En cours' }}
                    </span>
                    <button type="button" id="cancel-job-btn" class="ml-2 flex-shrink-0 text-xs font-bold px-2 py-1 rounded-md bg-red-100 text-red-700 hover:bg-red-200 transition-colors" title="Arrêter l'analyse">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        {{-- Résultat final --}}
        <div id="ia-result" class="hidden mt-4 rounded-xl p-4 border">
            <p class="text-sm font-semibold" id="ia-result-msg"></p>
        </div>
    </div>

{{-- ── Barre de recherche & filtres ── --}}
    <div class="card p-4">
        <form method="GET" action="{{ route('stocks.index') }}" class="flex flex-wrap items-center gap-3">

            {{-- Champ recherche --}}
            <div class="relative flex-1 min-w-[220px]">
                <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
                <input type="text" name="search" value="{{ $search }}"
                       placeholder="Code article, désignation…"
                       class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-slate-200 text-sm text-slate-900
                              focus:border-orange-500 focus:ring-2 focus:ring-orange-100 focus:outline-none transition-all">
            </div>

            {{-- Filtre magasin (Admin uniquement) --}}
            @if(isset($warehouses) && count($warehouses) > 0)
                <div class="relative min-w-[180px]">
                    <select name="warehouse" class="w-full pl-3 pr-8 py-2.5 rounded-xl border border-slate-200 text-sm text-slate-700 bg-white focus:border-orange-500 focus:ring-2 focus:ring-orange-100 focus:outline-none transition-all appearance-none cursor-pointer">
                        <option value="">Tous les magasins</option>
                        @foreach($warehouses as $wh)
                            <option value="{{ $wh }}" {{ (isset($selectedWarehouse) && $selectedWarehouse === $wh) ? 'selected' : '' }}>{{ $wh }}</option>
                        @endforeach
                    </select>
                    <svg class="absolute right-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                </div>
            @endif

            {{-- Filtre état (Admin uniquement) --}}
            @if(auth()->check() && auth()->user()->isAdmin())
                <div class="relative min-w-[160px]">
                    <select name="filter" class="w-full pl-3 pr-8 py-2.5 rounded-xl border border-slate-200 text-sm text-slate-700 bg-white focus:border-orange-500 focus:ring-2 focus:ring-orange-100 focus:outline-none transition-all appearance-none cursor-pointer">
                        <option value="">Tous les états</option>
                        <option value="healthy" {{ request('filter') === 'healthy' ? 'selected' : '' }}>Sains</option>
                        <option value="urgent" {{ request('filter') === 'urgent' ? 'selected' : '' }}>Ruptures</option>
                        <option value="under_rop" {{ request('filter') === 'under_rop' ? 'selected' : '' }}>Sous ROP</option>
                        <option value="dead" {{ request('filter') === 'dead' ? 'selected' : '' }}>Morts</option>
                        <option value="inactive" {{ request('filter') === 'inactive' ? 'selected' : '' }}>Inactifs</option>
                    </select>
                    <svg class="absolute right-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                </div>
            @endif

            {{-- Filtre ruptures --}}
            <label class="flex items-center gap-2 cursor-pointer select-none">
                <div class="relative">
                    <input type="checkbox" name="urgency" value="high"
                           id="urgency_check"
                           {{ request('urgency') === 'high' ? 'checked' : '' }}
                           class="sr-only peer">
                    <div class="w-9 h-5 bg-slate-200 peer-checked:bg-red-500 rounded-full transition-colors duration-200"></div>
                    <div class="absolute top-0.5 left-0.5 w-4 h-4 bg-white rounded-full shadow transition-transform duration-200 peer-checked:translate-x-4"></div>
                </div>
                <span class="text-sm font-medium text-slate-700">Ruptures uniquement</span>
                @if($alertCount > 0)
                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-bold bg-red-100 text-red-700">{{ $alertCount }}</span>
                @endif
            </label>

            <button type="submit" class="btn-primary text-sm py-2.5 px-5">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2a1 1 0 01-.293.707L13 13.414V19a1 1 0 01-.553.894l-4 2A1 1 0 017 21v-7.586L3.293 6.707A1 1 0 013 6V4z"/>
                </svg>
                Filtrer
            </button>

            @if($search || request('urgency'))
                <a href="{{ route('stocks.index') }}" class="btn-secondary text-sm py-2.5">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                    Effacer
                </a>
            @endif

            {{-- Résultat count --}}
            @if($stocks->total() > 0)
                <span class="text-xs text-slate-400 font-medium ml-1">
                    {{ number_format($stocks->total()) }} résultat{{ $stocks->total() > 1 ? 's' : '' }}
                    · page {{ $stocks->currentPage() }}/{{ $stocks->lastPage() }}
                </span>
            @endif

            {{-- Exporter CSV --}}
            <button type="submit" name="export" value="csv"
                    class="ml-auto inline-flex items-center gap-2 px-4 py-2.5 rounded-xl text-sm font-semibold
                           bg-emerald-50 text-emerald-700 border border-emerald-200
                           hover:bg-emerald-100 hover:border-emerald-300 transition-all duration-200">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
                Exporter CSV
            </button>
        </form>
    </div>

    {{-- ── Tableau stocks premium ── --}}
    <div class="card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="text-left" style="background: linear-gradient(to right, #f8fafc, #f1f5f9)">
                        <th class="py-3.5 px-6 text-xs font-bold text-slate-500 uppercase tracking-wider">Article</th>
                        <th class="py-3.5 px-4 text-xs font-bold text-slate-500 uppercase tracking-wider text-center">Statut</th>
                        <th class="py-3.5 px-4 text-xs font-bold text-slate-500 uppercase tracking-wider text-center" title="Classification basée sur le volume financier (A = Forte valeur, C = Faible valeur)">Classe <span class="cursor-help opacity-60">❓</span></th>
                        <th class="py-3.5 px-6 text-xs font-bold text-slate-500 uppercase tracking-wider text-right">Stock actuel</th>
                        <th class="py-3.5 px-6 text-xs font-bold text-slate-500 uppercase tracking-wider text-right" title="Demande prévue par l'Intelligence Artificielle pour les 30 prochains jours">Demande IA <span class="cursor-help opacity-60">❓</span></th>
                        <th class="py-3.5 px-6 text-xs font-bold text-slate-500 uppercase tracking-wider" title="EOQ : Quantité idéale à commander (minimise les coûts) &#10;ROP : Seuil d'alerte pour lancer la commande">EOQ · ROP <span class="cursor-help opacity-60">❓</span></th>
                        <th class="py-3.5 px-6 text-xs font-bold text-slate-500 uppercase tracking-wider">Recommandation</th>
                        <th class="py-3.5 px-6 text-xs font-bold text-slate-500 uppercase tracking-wider text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @forelse($stocks as $stock)
                    @php
                        $statut = $stock->statut_dashboard;
                        $stockRatio = ($stock->calculated_reorder_point > 0)
                            ? min(100, ($stock->stock_on_hand / max($stock->calculated_reorder_point, 1)) * 100)
                            : 50;
                        $barColor = match($statut['label']) {
                            'Inactifs' => '#94a3b8',
                            'Morts' => '#64748b',
                            'Ruptures' => '#ef4444',
                            'Sous ROP' => '#f59e0b',
                            default => '#22c55e'
                        };
                        $bgColor = match($statut['label']) {
                            'Inactifs', 'Morts' => 'bg-slate-50/50 hover:bg-slate-50',
                            'Ruptures' => 'bg-red-50/30 hover:bg-red-50',
                            'Sous ROP' => 'bg-orange-50/30 hover:bg-orange-50',
                            default => 'hover:bg-slate-50/30'
                        };
                    @endphp
                    <tr class="group transition-colors duration-150 {{ $bgColor }}">

                        {{-- Article --}}
                        <td class="py-4 px-6">
                            <div class="flex items-center gap-3">
                                {{-- Indicateur couleur latéral --}}
                                <div class="w-1 h-10 rounded-full flex-shrink-0"
                                     style="background: {{ $barColor }}"></div>
                                <div class="min-w-0">
                                    <p class="font-bold text-slate-900 text-sm">{{ $stock->article_code }}</p>
                                    <p class="text-xs text-slate-500 mt-0.5 max-w-xs truncate">{{ $stock->designation }}</p>
                                </div>
                            </div>
                        </td>

                        {{-- Statut --}}
                        <td class="py-4 px-4 text-center">
                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-bold border {{ $statut['color'] }}">
                                @if($statut['label'] === 'Ruptures')
                                    <span class="w-1.5 h-1.5 rounded-full bg-red-500 animate-pulse"></span>
                                @endif
                                {{ $statut['label'] }}
                            </span>
                        </td>

                        {{-- Classe ABC --}}
                        <td class="py-4 px-4 text-center">
                            <span class="inline-flex items-center justify-center w-8 h-8 rounded-lg text-xs font-bold
                                @if($stock->category_class === 'A') bg-amber-100 text-amber-800 ring-1 ring-amber-200
                                @elseif($stock->category_class === 'B') bg-blue-100 text-blue-800 ring-1 ring-blue-200
                                @else bg-slate-100 text-slate-600 ring-1 ring-slate-200 @endif">
                                {{ $stock->category_class ?? '—' }}
                            </span>
                        </td>

                        {{-- Stock actuel + mini barre --}}
                        <td class="py-4 px-6 text-right">
                            <div class="flex flex-col items-end gap-1.5">
                                <div class="flex items-center gap-2">
                                    <span class="font-bold text-slate-900">{{ number_format($stock->stock_on_hand, 0) }}</span>
                                </div>
                                {{-- Mini barre de niveau --}}
                                <div class="w-20 h-1.5 bg-slate-100 rounded-full overflow-hidden">
                                    <div class="h-full rounded-full transition-all duration-500"
                                         style="width: {{ min(100, $stockRatio) }}%; background: {{ $barColor }}"></div>
                                </div>
                            </div>
                        </td>

                        {{-- Demande IA --}}
                        <td class="py-4 px-6 text-right">
                            @if($stock->ai_predicted_demand > 0)
                                <div class="flex flex-col items-end gap-1">
                                    <span class="font-bold text-emerald-700">{{ number_format($stock->ai_predicted_demand, 0) }}</span>
                                    <span class="text-xs text-slate-400">unités / période</span>
                                </div>
                            @else
                                <span class="text-slate-300 text-sm">—</span>
                            @endif
                        </td>

                        {{-- EOQ · ROP --}}
                        <td class="py-4 px-6">
                            <div class="flex flex-wrap gap-1.5">
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-orange-50 border border-orange-100 text-xs font-semibold text-orange-700">
                                    <span class="text-orange-400 font-normal">EOQ</span>
                                    {{ number_format($stock->calculated_eoq, 0) }}
                                </span>
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-slate-50 border border-slate-200 text-xs font-semibold text-slate-600">
                                    <span class="text-slate-400 font-normal">ROP</span>
                                    {{ number_format($stock->calculated_reorder_point, 0) }}
                                </span>
                            </div>
                        </td>

                        {{-- Recommandation Système --}}
                        <td class="py-4 px-6">
                            @if($statut['label'] === 'Inactifs' || $statut['label'] === 'Morts')
                                <span class="inline-flex items-center gap-1 px-2 py-1 rounded-md text-xs font-bold bg-slate-100 text-slate-600">
                                    💤 Aucun besoin
                                </span>
                            @elseif($statut['label'] === 'Ruptures' || $stock->stock_on_hand <= $stock->calculated_reorder_point)
                                @if($stock->calculated_eoq > 0)
                                    <span class="inline-flex items-center gap-1 px-2 py-1 rounded-md text-xs font-bold bg-red-100 text-red-700">
                                        🛒 Commander {{ number_format($stock->calculated_eoq, 0) }}
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 px-2 py-1 rounded-md text-xs font-bold bg-red-100 text-red-700">
                                        ⚠️ À réapprovisionner
                                    </span>
                                @endif
                            @elseif($stock->stock_on_hand > ($stock->calculated_reorder_point * 2) && $stock->calculated_reorder_point > 0)
                                <span class="inline-flex items-center gap-1 px-2 py-1 rounded-md text-xs font-bold bg-blue-50 border border-blue-200 text-blue-700">
                                    📉 Sur-stockage
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1 px-2 py-1 rounded-md text-xs font-medium text-emerald-700">
                                    ✅ Niveau sain
                                </span>
                            @endif
                        </td>

                        {{-- Action --}}
                        <td class="py-4 px-6 text-right">
                            <a href="{{ route('stocks.show', $stock) }}"
                               class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-xs font-bold
                                      bg-orange-500 text-white shadow-sm shadow-orange-200
                                      hover:bg-orange-600 hover:shadow-md hover:shadow-orange-200
                                      group-hover:scale-105 transition-all duration-200">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                                </svg>
                                IA Live
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="py-20 text-center">
                            <div class="flex flex-col items-center gap-4">
                                <div class="w-16 h-16 rounded-2xl bg-slate-100 flex items-center justify-center">
                                    <svg class="w-8 h-8 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                                    </svg>
                                </div>
                                @if($search || request('urgency'))
                                    <div>
                                        <p class="font-semibold text-slate-700">Aucun résultat pour "{{ $search }}"</p>
                                        <p class="text-sm text-slate-400 mt-1">Essayez d'autres termes ou <a href="{{ route('stocks.index') }}" class="text-orange-600 hover:underline">réinitialisez le filtre</a></p>
                                    </div>
                                @else
                                    <div>
                                        <p class="font-semibold text-slate-700">Aucun stock disponible</p>
                                        <p class="text-sm text-slate-400 mt-1">Importez votre extraction JDE via le panneau ci-dessus</p>
                                    </div>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if($stocks->hasPages())
        <div class="px-6 py-4 border-t border-slate-100 bg-slate-50/50">
            {{ $stocks->links() }}
        </div>
        @endif
    </div>
</div>


<script>
// ── Animation shimmer ──────────────────────────────────────────
const styleEl = document.createElement('style');
styleEl.textContent = `
  @keyframes shimmer {
    0%   { background-position: -200% 0; }
    100% { background-position:  200% 0; }
  }
  #progress-shimmer {
    background: linear-gradient(90deg,
        transparent 0%, rgba(255,255,255,0.12) 50%, transparent 100%);
    background-size: 200% 100%;
    animation: shimmer 1.8s ease-in-out infinite;
  }
`;
document.head.appendChild(styleEl);

// ── Refs DOM ───────────────────────────────────────────────────
const form        = document.getElementById('jdeImportForm');
const submitBtn   = document.getElementById('importSubmitBtn');
const fileInput   = document.getElementById('jde_file');
const fileLabel   = document.getElementById('fileLabel');
const progressPanel = document.getElementById('ia-progress-panel');
const uploadPhase = document.getElementById('upload-phase');
const uploadBar   = document.getElementById('upload-bar');
const uploadPct   = document.getElementById('upload-pct');

// Tracking ETA
let jobStartTime  = null;
let pollingTimer  = null;
let activeHistoryId = null;

// ── Affichage du nom de fichier sélectionné ────────────────────
fileInput.addEventListener('change', () => {
    if (fileInput.files.length) {
        const sizeMB = (fileInput.files[0].size / 1024 / 1024).toFixed(1);
        fileLabel.textContent = `${fileInput.files[0].name} (${sizeMB} Mo)`;
    }
});

// ── Soumission du formulaire ───────────────────────────────────
form.addEventListener('submit', function(e) {
    e.preventDefault();

    if (!fileInput.files.length) {
        alert('Veuillez sélectionner un fichier CSV.');
        return;
    }

    const formData = new FormData(this);

    // Désactiver le bouton
    submitBtn.disabled = true;
    submitBtn.innerHTML = `<svg class="w-4 h-4 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
            d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
    </svg> Envoi…`;

    // Afficher la phase upload
    progressPanel.classList.remove('hidden');
    uploadPhase.classList.remove('hidden');
    resetAIPhaseUI();

    // ── XHR avec suivi d'upload ──
    const xhr = new XMLHttpRequest();

    xhr.upload.addEventListener('progress', (e) => {
        if (e.lengthComputable) {
            const pct = Math.round((e.loaded / e.total) * 100);
            uploadBar.style.width = pct + '%';
            uploadPct.textContent = pct + '%';
        }
    });

    xhr.onload = () => {
        uploadPhase.classList.add('hidden');

        try {
            const data = JSON.parse(xhr.responseText);
            if (xhr.status >= 200 && xhr.status < 300 && data.success && data.queued) {
                // Job dispatché → démarrer le polling
                activeHistoryId = data.history_id;
                jobStartTime    = Date.now();
                document.getElementById('stat-filename').textContent = fileInput.files[0].name;
                document.getElementById('filename-row') && (document.getElementById('filename-row').style.display = '');
                document.getElementById('progress-shimmer').classList.remove('hidden');
                setAILabel('⚡ Job démarré — traitement en arrière-plan…');
                startPolling(data.history_id);
                submitBtn.innerHTML = `<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                </svg> Fichier envoyé`;

            } else {
                showResult(false, data.message || 'Erreur inconnue.');
                resetSubmitBtn();
            }
        } catch {
            showResult(false, 'Erreur de lecture de la réponse serveur.');
            resetSubmitBtn();
        }
    };

    xhr.onerror = () => {
        uploadPhase.classList.add('hidden');
        showResult(false, 'Erreur réseau — vérifiez que Laravel est démarré.');
        resetSubmitBtn();
    };

    xhr.open('POST', form.action, true);
    xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
    xhr.send(formData);
});

// ── Annulation d'un job ────────────────────────────────────────
const cancelBtn = document.getElementById('cancel-job-btn');
if (cancelBtn) {
    cancelBtn.addEventListener('click', () => {
        if (!activeHistoryId || !confirm("Voulez-vous vraiment arrêter l'analyse IA en cours ?")) return;
        
        cancelBtn.disabled = true;
        fetch(`/imports/${activeHistoryId}/cancel`, {
            method: 'POST',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value
            }
        }).then(r => r.json()).then(data => {
            if (data.success) {
                clearInterval(pollingTimer);
                document.getElementById('progress-shimmer').classList.add('hidden');
                document.getElementById('ai-bar').style.background = '#64748b'; // slate-500
                setAILabel('🛑 Analyse arrêtée par l\'utilisateur.');
                document.getElementById('stat-status').textContent = '🛑 Arrêté';
                document.getElementById('stat-status').style = 'background:#f1f5f9; color:#475569';
                showResult(false, 'L\'analyse a été interrompue. ' + data.message);
                resetSubmitBtn();
            } else {
                alert(data.message);
                cancelBtn.disabled = false;
            }
        }).catch(() => {
            alert("Erreur réseau lors de l'annulation.");
            cancelBtn.disabled = false;
        });
    });
}

// ── Polling toutes les 2 secondes ─────────────────────────────
function startPolling(historyId) {
    if (pollingTimer) clearInterval(pollingTimer);
    pollingTimer = setInterval(() => {
        fetch(`/imports/${historyId}/progress`, {
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(r => r.json())
        .then(data => {
            updateProgressUI(data);
            if (data.status === 'completed' || data.status === 'failed') {
                clearInterval(pollingTimer);
                onJobDone(data);
            }
        })
        .catch(() => {});
    }, 2000);
}

// ── Mise à jour de l'UI ────────────────────────────────────────
function updateProgressUI(data) {
    const pct       = data.progress_percent || 0;
    const processed = data.processed_rows   || 0;
    const total     = data.total_rows        || 0;
    const updated   = data.rows_analyzed     || 0;

    // Barre
    document.getElementById('ai-bar').style.width   = pct + '%';
    document.getElementById('ai-pct').textContent   = pct + '%';
    document.getElementById('ai-bar-pct').textContent = pct > 5 ? pct + '%' : '';

    // Compteurs
    document.getElementById('stat-processed').textContent = processed.toLocaleString('fr-FR');
    document.getElementById('stat-total').textContent     = total > 0 ? total.toLocaleString('fr-FR') : '—';
    document.getElementById('stat-updated').textContent   = updated.toLocaleString('fr-FR');

    // Lots
    const totalLots  = total > 0 ? Math.ceil(total / 50) : '?';
    const doneLots   = Math.ceil(processed / 50);
    document.getElementById('stat-lots').textContent = `${doneLots} / ${totalLots}`;

    // Label statut
    if (data.status === 'queued') {
        setAILabel('⏳ En file d\'attente — le worker va démarrer…');
        document.getElementById('stat-status').textContent = '⏳ En attente';
    } else if (data.status === 'processing') {
        const lotNum = Math.ceil(processed / 50);
        setAILabel(`🤖 Lot ${lotNum}/${totalLots} — envoi à Optimine 243…`);
        document.getElementById('stat-status') && (document.getElementById('stat-status').textContent = '⚡ En cours');
    }

    // ── Calcul du temps restant estimé ──
    if (jobStartTime && processed > 0 && total > 0 && pct < 100) {
        const elapsed   = (Date.now() - jobStartTime) / 1000;           // secondes
        const speed     = processed / elapsed;                           // articles/s
        const remaining = Math.max(0, (total - processed) / speed);     // secondes restantes
        document.getElementById('ai-eta').textContent = '⏱ ' + formatETA(remaining);
    } else if (pct >= 100) {
        document.getElementById('ai-eta').textContent = '';
    }
}

function formatETA(seconds) {
    if (seconds < 60)  return `~${Math.round(seconds)}s restantes`;
    if (seconds < 3600) {
        const m = Math.floor(seconds / 60);
        const s = Math.round(seconds % 60);
        return `~${m}m ${s}s restantes`;
    }
    const h = Math.floor(seconds / 3600);
    const m = Math.floor((seconds % 3600) / 60);
    return `~${h}h ${m}m restantes`;
}

// ── Fin du job ─────────────────────────────────────────────────
function onJobDone(data) {
    document.getElementById('progress-shimmer').classList.add('hidden');

    if (data.status === 'completed') {
        document.getElementById('ai-bar').style.width = '100%';
        document.getElementById('ai-bar').style.background = 'linear-gradient(90deg, #10b981, #059669)';
        document.getElementById('ai-bar').style.boxShadow = '0 0 12px rgba(16,185,129,0.4)';
        document.getElementById('ai-pct').textContent    = '100%';
        document.getElementById('ai-bar-pct').textContent = '100%';
        document.getElementById('ai-eta').textContent    = '';
        setAILabel(' Analyse terminée avec succès !');

        const msg = ` ${(data.rows_analyzed||0).toLocaleString('fr-FR')} stocks mis à jour sur ${(data.total_rows||0).toLocaleString('fr-FR')} articles.`
                  + (data.alerts_generated > 0 ? `  ${data.alerts_generated} ruptures détectées.` : '');
        showResult(true, msg);

        setTimeout(() => window.location.reload(), 3000);

    } else {
        document.getElementById('ai-bar').style.background = 'linear-gradient(90deg, #ef4444, #dc2626)';
        document.getElementById('ai-bar').style.boxShadow = 'none';
        setAILabel(' Le traitement a échoué.');
        showResult(false, data.error_message || 'Erreur inconnue.');
        resetSubmitBtn();
    }
}

function setAILabel(text) {
    const el = document.getElementById('ai-label');
    el.innerHTML = text; // Permet les emojis directement
}

function showResult(success, msg) {
    const box = document.getElementById('ia-result');
    const p   = document.getElementById('ia-result-msg');
    box.classList.remove('hidden');

    if (success) {
        box.className    = 'mt-4 rounded-xl p-4 border bg-emerald-50 border-emerald-200';
        p.className      = 'text-sm font-semibold text-emerald-800';
    } else {
        box.className    = 'mt-4 rounded-xl p-4 border bg-red-50 border-red-200';
        p.className      = 'text-sm font-semibold text-red-800';
    }
    p.textContent = msg;
}

function resetAIPhaseUI() {
    document.getElementById('ai-bar').style.width  = '0%';
    document.getElementById('ai-bar').style.background = 'linear-gradient(90deg, #f97316, #ea580c)';
    document.getElementById('ai-bar').style.boxShadow = '0 0 12px rgba(249,115,22,0.4)';
    document.getElementById('ai-pct').textContent  = '0%';
    document.getElementById('ai-bar-pct').textContent = '';
    document.getElementById('ai-eta').textContent  = '';
    document.getElementById('stat-processed').textContent = '0';
    document.getElementById('stat-total').textContent     = '—';
    document.getElementById('stat-updated').textContent   = '0';
    document.getElementById('stat-lots').textContent      = '—';
    document.getElementById('ia-result').classList.add('hidden');
}

function resetSubmitBtn() {
    submitBtn.disabled = false;
    submitBtn.innerHTML = `<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
    </svg> Lancer l'Analyse IA`;
    submitBtn.className = 'btn-primary text-xs px-5 py-2';
}

// ── Reprise automatique si un job est en cours au chargement ──
@if($activeJob)
(function() {
    activeHistoryId = {{ $activeJob->id }};
    jobStartTime    = Date.now() - ({{ $activeJob->processed_rows ?? 0 }} > 0
        ? ({{ $activeJob->processed_rows ?? 0 }} / 50 * 2000)
        : 0);
    startPolling(activeHistoryId);
})();
@endif
</script>
@endsection
