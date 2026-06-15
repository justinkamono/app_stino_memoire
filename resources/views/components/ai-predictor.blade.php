@props([
    'aiResult' => null,
    'iaOnline' => false,
    'predictRoute' => null,
    'articleCode' => null,
])

@php
    $hasSuccess = is_array($aiResult) && ! ($aiResult['error'] ?? true);
    $urgency = $hasSuccess ? strtoupper($aiResult['urgency'] ?? 'LOW') : null;
@endphp

<div class="rounded-2xl border border-slate-200 bg-gradient-to-br from-orange-50 via-white to-emerald-50 p-6 shadow-sm hover:shadow-md transition-shadow">
    <div class="flex items-start justify-between gap-4 mb-6">
        <div>
            <p class="text-xs font-bold uppercase tracking-widest text-orange-600">Optimine Predictor</p>
            <h3 class="text-xl font-bold text-slate-900 mt-1">Analyse IA — Kamoa Copper</h3>
            <p class="text-sm text-slate-600 mt-1">Ensemble XGBoost · RandomForest · GradientBoosting</p>
        </div>
        @if($iaOnline)
            <span class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs font-semibold">
                <span class="relative flex h-2 w-2">
                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                    <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-600"></span>
                </span>
                IA Active
            </span>
        @else
            <span class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-red-50 border border-red-200 text-red-800 text-xs font-semibold">
                <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/></svg>
                IA Hors ligne
            </span>
        @endif
    </div>

    @if($hasSuccess)
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
            <div class="rounded-2xl bg-white border border-slate-200 p-4 shadow-sm">
                <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Précision IA <span class="text-red-500 cursor-help" title="Marge d'erreur de ±8.83% due aux variables externes">❓</span></p>
                <p class="text-2xl font-bold text-emerald-600 mt-1">{{ $aiResult['model_accuracy'] ?? config('services.python_ia.model_accuracy', '91.17') . '%' }}</p>
            </div>
            <div class="rounded-2xl bg-white border border-slate-200 p-4 shadow-sm">
                <p class="text-xs font-semibold text-slate-600 uppercase" title="Consommation totale estimée par l'IA pour le mois à venir">Demande prévue <span class="cursor-help opacity-60">❓</span></p>
                <p class="text-2xl font-bold text-slate-900 mt-1">{{ (int) ($aiResult['ai_predicted_demand'] ?? 0) }} <span class="text-sm font-medium text-slate-600">u/mois</span></p>
            </div>
            <div class="rounded-2xl bg-white border border-slate-200 p-4 shadow-sm">
                <p class="text-xs font-semibold text-slate-600 uppercase" title="Votre inventaire physique actuel">Stock actuel <span class="cursor-help opacity-60">❓</span></p>
                <p class="text-2xl font-bold text-slate-900 mt-1">{{ (int) ($aiResult['current_stock'] ?? 0) }}</p>
            </div>
            <div class="rounded-2xl bg-white border border-slate-200 p-4 shadow-sm">
                <p class="text-xs font-semibold text-slate-600 uppercase" title="La Quantité Économique (EOQ) recommandée à commander pour éviter les surcoûts">Qté suggérée <span class="cursor-help opacity-60">❓</span></p>
                <p class="text-2xl font-bold text-orange-600 mt-1">{{ (int) ($aiResult['suggested_order_qty'] ?? 0) }}</p>
            </div>
        </div>

        <div class="rounded-2xl bg-white border border-slate-200 p-5 mb-4 shadow-sm relative overflow-hidden">
            <div class="absolute top-0 right-0 p-4 opacity-5 pointer-events-none">
                <svg class="w-24 h-24" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2L2 7v10c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V7l-10-5zm0 18.5c-3.66-1.07-6.5-4.32-7.5-8.5h15c-1-4.18-3.84-7.43-7.5-8.5z"/></svg>
            </div>
            
            <div class="flex flex-wrap items-center gap-3 mb-4">
                @if($urgency === 'HIGH')
                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-red-100 text-red-800 text-xs font-bold border border-red-200">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                        Rupture Imminente
                    </span>
                @elseif($urgency === 'MEDIUM')
                    <span class="inline-flex items-center px-3 py-1.5 rounded-full bg-amber-100 text-amber-900 text-xs font-bold border border-amber-200">⚠️ Attention Requise</span>
                @else
                    <span class="inline-flex items-center px-3 py-1.5 rounded-full bg-emerald-100 text-emerald-800 text-xs font-bold border border-emerald-200">✅ Stock Sain</span>
                @endif
                <span class="text-sm text-slate-600 bg-slate-100 px-3 py-1 rounded-full">Seuil d'alerte (ROP) : <strong class="text-slate-900">{{ (int) ($aiResult['reorder_point'] ?? 0) }}</strong></span>
            </div>
            
            <div class="border-l-4 border-orange-400 pl-4 py-1">
                <p class="text-xs font-bold text-orange-600 uppercase tracking-wider mb-1">Analyse du système</p>
                <p class="text-base font-medium text-slate-800 leading-relaxed">{{ $aiResult['recommendation'] ?? '—' }}</p>
            </div>
            
            @if(!empty($aiResult['model_info']['name']))
                <p class="text-xs text-slate-400 mt-4 text-right">Généré par {{ $aiResult['model_info']['name'] }} v{{ $aiResult['model_info']['version'] ?? '—' }}</p>
            @endif
        </div>

        @if($predictRoute)
            <form action="{{ $predictRoute }}" method="POST">
                @csrf
                <button type="submit" class="w-full btn-primary inline-flex items-center justify-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                    Relancer l'analyse Optimine
                </button>
            </form>
        @endif
    @else
        <div class="rounded-2xl bg-amber-50 border border-amber-200 p-5 text-amber-900">
            <p class="font-semibold">Moteur IA non disponible</p>
            <p class="text-sm mt-2 text-amber-800">{{ $aiResult['message'] ?? 'Démarrez le service Python sur le port 5000.' }}</p>
            <p class="text-xs mt-3 text-amber-700 font-mono">cd kamoa-copper-optimization/src && python app.py</p>
        </div>
        @if($predictRoute && $iaOnline)
            <form action="{{ $predictRoute }}" method="POST" class="mt-4">
                @csrf
                <button type="submit" class="w-full btn-primary">Lancer l'analyse</button>
            </form>
        @endif
    @endif
</div>
