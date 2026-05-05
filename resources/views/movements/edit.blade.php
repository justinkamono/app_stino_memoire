@extends('layouts.app')

@section('page_title', 'Modifier le Mouvement')
@section('page_description', 'Mettez à jour ce mouvement de stock')

@section('content')
<div class="space-y-6">
    <!-- HEADER -->
    <div class="relative overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-r from-blue-500/20 to-transparent rounded-xl blur-xl"></div>
        <div class="relative bg-gradient-to-r from-slate-800 to-slate-900 rounded-xl p-8 border border-blue-500/30">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-white mb-2">Modifier Mouvement</h1>
                    <p class="text-slate-400">Mise à jour de l'enregistrement de stock</p>
                </div>
                <svg class="w-16 h-16 text-blue-400/30" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4"/>
                </svg>
            </div>
        </div>
    </div>

    <!-- FORM CARD -->
    <div class="bg-gradient-to-br from-slate-800 to-slate-900 rounded-xl p-8 border border-slate-700">
        <form action="{{ route('movements.update', $movement) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')

            <!-- Article Selection -->
            <div>
                <label for="article_id" class="block text-sm font-semibold text-slate-200 mb-3">
                    <span class="flex items-center gap-2">
                        <svg class="w-4 h-4 text-blue-400" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M3 4a1 1 0 011-1h12a1 1 0 011 1v2a1 1 0 01-1 1H4a1 1 0 01-1-1V4zM3 10a1 1 0 011-1h12a1 1 0 011 1v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6zM9 13a1 1 0 100-2 1 1 0 000 2z"/>
                        </svg>
                        Article
                    </span>
                </label>
                <select name="article_id" id="article_id" class="w-full bg-slate-700/50 border border-slate-600 rounded-lg px-4 py-3 text-white placeholder-slate-400 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 transition-all" required>
                    <option value="">-- Sélectionner un article --</option>
                    @foreach($articles as $article)
                        <option value="{{ $article->id }}" {{ old('article_id', $movement->article_id) == $article->id ? 'selected' : '' }}>
                            {{ $article->item_code }} - {{ $article->designation }}
                        </option>
                    @endforeach
                </select>
                @error('article_id') <p class="text-red-400 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            <!-- Date Transaction -->
            <div>
                <label for="transaction_date" class="block text-sm font-semibold text-slate-200 mb-3">
                    <span class="flex items-center gap-2">
                        <svg class="w-4 h-4 text-blue-400" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zM4 8h12v8H4V8z" clip-rule="evenodd"/>
                        </svg>
                        Date de transaction
                    </span>
                </label>
                <input type="datetime-local" name="transaction_date" id="transaction_date" value="{{ old('transaction_date', $movement->transaction_date->format('Y-m-d\TH:i')) }}" class="w-full bg-slate-700/50 border border-slate-600 rounded-lg px-4 py-3 text-white placeholder-slate-400 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 transition-all" required>
                @error('transaction_date') <p class="text-red-400 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            <!-- Movement Type -->
            <div>
                <label for="movement_type" class="block text-sm font-semibold text-slate-200 mb-3">Type de mouvement <span class="text-red-400">*</span></label>
                <select name="movement_type" id="movement_type" class="w-full bg-slate-700/50 border border-slate-600 rounded-lg px-4 py-3 text-white placeholder-slate-400 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 transition-all" required>
                    <option value="entree" {{ old('movement_type', $movement->movement_type) === 'entree' ? 'selected' : '' }}>Entrée</option>
                    <option value="sortie" {{ old('movement_type', $movement->movement_type) === 'sortie' ? 'selected' : '' }}>Sortie</option>
                </select>
                @error('movement_type') <p class="text-red-400 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            <!-- Quantity -->
            <div>
                <label for="quantity" class="block text-sm font-semibold text-slate-200 mb-3">
                    <span class="flex items-center gap-2">
                        <svg class="w-4 h-4 text-blue-400" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M3 4a1 1 0 011-1h12a1 1 0 011 1v2a1 1 0 01-1 1H4a1 1 0 01-1-1V4zM3 10a1 1 0 011-1h6a1 1 0 011 1v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6zM14 9a1 1 0 00-1 1v6a2 2 0 002 2h2a2 2 0 002-2v-6a1 1 0 00-1-1h-3z"/>
                        </svg>
                        Quantité
                    </span>
                </label>
                <input type="number" min="0" name="quantity" id="quantity" value="{{ old('quantity', $movement->quantity) }}" class="w-full bg-slate-700/50 border border-slate-600 rounded-lg px-4 py-3 text-white placeholder-slate-400 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 transition-all" required>
                <p class="text-slate-400 text-xs mt-2">Saisir une valeur positive. Le type détermine si c'est une entrée ou une sortie.</p>
                @error('quantity') <p class="text-red-400 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            <!-- Reference JDE -->
            <div>
                <label for="reference_jde" class="block text-sm font-semibold text-slate-200 mb-3">
                    <span class="flex items-center gap-2">
                        <svg class="w-4 h-4 text-blue-400" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4z"/>
                        </svg>
                        Référence JDE
                    </span>
                </label>
                <input type="text" name="reference_jde" id="reference_jde" value="{{ old('reference_jde', $movement->reference_jde) }}" placeholder="ex: PO-2026-001" class="w-full bg-slate-700/50 border border-slate-600 rounded-lg px-4 py-3 text-white placeholder-slate-400 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 transition-all">
                @error('reference_jde') <p class="text-red-400 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            <!-- Production Tonnage -->
            <div>
                <label for="production_tonnage" class="block text-sm font-semibold text-slate-200 mb-3">
                    <span class="flex items-center gap-2">
                        <svg class="w-4 h-4 text-blue-400" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M2 11a1 1 0 011-1h2a1 1 0 011 1v5a1 1 0 01-1 1H3a1 1 0 01-1-1v-5zM8 7a1 1 0 011-1h2a1 1 0 011 1v9a1 1 0 01-1 1H9a1 1 0 01-1-1V7zM14 4a1 1 0 011-1h2a1 1 0 011 1v12a1 1 0 01-1 1h-2a1 1 0 01-1-1V4z"/>
                        </svg>
                        Tonnage de production
                    </span>
                </label>
                <input type="number" step="0.01" name="production_tonnage" id="production_tonnage" value="{{ old('production_tonnage', $movement->production_tonnage) }}" placeholder="0.00" class="w-full bg-slate-700/50 border border-slate-600 rounded-lg px-4 py-3 text-white placeholder-slate-400 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 transition-all">
                @error('production_tonnage') <p class="text-red-400 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            <!-- ACTION BUTTONS -->
            <div class="flex gap-3 pt-6 border-t border-slate-700">
                <a href="{{ route('movements.index') }}" class="flex-1 bg-slate-700 hover:bg-slate-600 text-white font-semibold py-3 px-6 rounded-lg transition-all duration-200 flex items-center justify-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                    Annuler
                </a>
                <button type="submit" class="flex-1 bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white font-semibold py-3 px-6 rounded-lg transition-all duration-200 flex items-center justify-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                    Mettre à jour
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
