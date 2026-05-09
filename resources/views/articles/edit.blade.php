@extends('layouts.app')

@section('page_title', 'Modifier l\'Article')
@section('page_description', 'Mettez à jour les informations de cet article')

@section('content')
<div class="max-w-2xl mx-auto">
    <!-- Header -->
    <div class="mb-8">
        <a href="{{ route('articles.show', $article) }}" class="inline-flex items-center gap-2 text-orange-400 hover:text-orange-300 mb-4 font-semibold">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
            Retour au détail
        </a>
        <h1 class="text-3xl font-bold mb-2">Modifier l'article</h1>
        <p class="text-slate-400">{{ $article->item_code }} - {{ $article->designation }}</p>
    </div>

    <!-- Form Card -->
    <div class="relative rounded-xl bg-gradient-to-br from-slate-800 to-slate-900 p-8 border border-slate-700 overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-br from-orange-500/5 to-transparent pointer-events-none"></div>
        <div class="relative">
            <form action="{{ route('articles.update', $article) }}" method="POST" class="space-y-6">
                @csrf
                @method('PUT')

                <!-- Code Article -->
                <div>
                    <label for="item_code" class="block text-sm font-semibold mb-2 text-white">Code Article <span class="text-red-400">*</span></label>
                    <input 
                        type="text" 
                        name="item_code" 
                        id="item_code" 
                        value="{{ old('item_code', $article->item_code) }}"
                        class="w-full px-4 py-3 rounded-lg bg-slate-700/50 border border-slate-600 text-white placeholder-slate-500 focus:border-orange-500 focus:ring-2 focus:ring-orange-500/20 transition-all"
                        required
                    >
                    @error('item_code') 
                        <p class="text-red-400 text-sm mt-1">{{ $message }}</p> 
                    @enderror
                </div>

                <!-- Désignation -->
                <div>
                    <label for="designation" class="block text-sm font-semibold mb-2 text-white">Désignation <span class="text-red-400">*</span></label>
                    <input 
                        type="text" 
                        name="designation" 
                        id="designation" 
                        value="{{ old('designation', $article->designation) }}"
                        class="w-full px-4 py-3 rounded-lg bg-slate-700/50 border border-slate-600 text-white placeholder-slate-500 focus:border-orange-500 focus:ring-2 focus:ring-orange-500/20 transition-all"
                        required
                    >
                    @error('designation') 
                        <p class="text-red-400 text-sm mt-1">{{ $message }}</p> 
                    @enderror
                </div>

                <!-- Catégorie -->
                <div>
                    <label for="category" class="block text-sm font-semibold mb-2 text-white">Catégorie ABC <span class="text-red-400">*</span></label>
                    <select 
                        name="category" 
                        id="category"
                        class="w-full px-4 py-3 rounded-lg bg-slate-700/50 border border-slate-600 text-white focus:border-orange-500 focus:ring-2 focus:ring-orange-500/20 transition-all"
                        required
                    >
                        <option value="">Sélectionner une catégorie</option>
                        <option value="A" {{ old('category', $article->category) == 'A' ? 'selected' : '' }}>A - Haute Valeur / Haute Criticité</option>
                        <option value="B" {{ old('category', $article->category) == 'B' ? 'selected' : '' }}>B - Valeur Moyenne</option>
                        <option value="C" {{ old('category', $article->category) == 'C' ? 'selected' : '' }}>C - Faible Valeur</option>
                    </select>
                    @error('category') 
                        <p class="text-red-400 text-sm mt-1">{{ $message }}</p> 
                    @enderror
                </div>

                <!-- Two Column Layout -->
                <div class="grid grid-cols-2 gap-6">
                    <!-- Prix Unitaire -->
                    <div>
                        <label for="unit_price" class="block text-sm font-semibold mb-2 text-white">Prix Unitaire (€) <span class="text-red-400">*</span></label>
                        <input 
                            type="number" 
                            step="0.01" 
                            name="unit_price" 
                            id="unit_price" 
                            value="{{ old('unit_price', $article->unit_price) }}"
                            class="w-full px-4 py-3 rounded-lg bg-slate-700/50 border border-slate-600 text-white placeholder-slate-500 focus:border-orange-500 focus:ring-2 focus:ring-orange-500/20 transition-all"
                            required
                        >
                        @error('unit_price') 
                            <p class="text-red-400 text-sm mt-1">{{ $message }}</p> 
                        @enderror
                    </div>

                    <!-- Lead Time -->
                    <div>
                        <label for="lead_time_days" class="block text-sm font-semibold mb-2 text-white">Délai de Livraison (jours) <span class="text-red-400">*</span></label>
                        <input 
                            type="number" 
                            name="lead_time_days" 
                            id="lead_time_days" 
                            value="{{ old('lead_time_days', $article->lead_time_days) }}"
                            class="w-full px-4 py-3 rounded-lg bg-slate-700/50 border border-slate-600 text-white placeholder-slate-500 focus:border-orange-500 focus:ring-2 focus:ring-orange-500/20 transition-all"
                            required
                        >
                        @error('lead_time_days') 
                            <p class="text-red-400 text-sm mt-1">{{ $message }}</p> 
                        @enderror
                    </div>
                </div>

                <!-- Stock Actuel -->
                <div>
                    <label for="current_stock" class="block text-sm font-semibold mb-2 text-white">Stock Actuel (unités) <span class="text-red-400">*</span></label>
                    <input 
                        type="number" 
                        name="current_stock" 
                        id="current_stock" 
                        value="{{ old('current_stock', $article->current_stock) }}"
                        class="w-full px-4 py-3 rounded-lg bg-slate-700/50 border border-slate-600 text-white placeholder-slate-500 focus:border-orange-500 focus:ring-2 focus:ring-orange-500/20 transition-all"
                        required
                    >
                    @error('current_stock') 
                        <p class="text-red-400 text-sm mt-1">{{ $message }}</p> 
                    @enderror
                </div>

                <!-- Seuil de Sécurité -->
                <div>
                    <label for="safety_stock" class="block text-sm font-semibold mb-2 text-white">Seuil de sécurité (unités) <span class="text-red-400">*</span></label>
                    <input 
                        type="number" 
                        name="safety_stock" 
                        id="safety_stock" 
                        value="{{ old('safety_stock', $article->safety_stock) }}"
                        class="w-full px-4 py-3 rounded-lg bg-slate-700/50 border border-slate-600 text-white placeholder-slate-500 focus:border-orange-500 focus:ring-2 focus:ring-orange-500/20 transition-all"
                        required
                    >
                    @error('safety_stock') 
                        <p class="text-red-400 text-sm mt-1">{{ $message }}</p> 
                    @enderror
                </div>

                <!-- Article Critique -->
                <div class="pt-4 border-t border-slate-700">
                    <label class="flex items-center gap-3 cursor-pointer">
                        <input 
                            type="checkbox" 
                            name="is_critical" 
                            value="1" 
                            {{ old('is_critical', $article->is_critical) ? 'checked' : '' }}
                            class="w-5 h-5 rounded border-slate-600 bg-slate-700/50 text-orange-500 focus:ring-2 focus:ring-orange-500/20 transition-all"
                        >
                        <span class="font-semibold text-white">Cet article est critique</span>
                        <svg class="w-4 h-4 text-slate-500" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                        </svg>
                    </label>
                    <p class="text-sm text-slate-500 mt-2 ml-8">Les articles critiques reçoivent une attention spéciale pour éviter les ruptures de stock.</p>
                </div>

                <!-- Actions -->
                <div class="flex items-center justify-between gap-4 pt-6 border-t border-slate-700">
                    <a href="{{ route('articles.show', $article) }}" class="px-6 py-3 rounded-lg bg-slate-700 hover:bg-slate-600 text-white font-semibold transition-colors">
                        Annuler
                    </a>
                    <button type="submit" class="px-6 py-3 rounded-lg bg-gradient-to-r from-orange-500 to-orange-600 hover:from-orange-600 hover:to-orange-700 text-white font-semibold transition-all shadow-lg">
                        Mettre à jour
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
