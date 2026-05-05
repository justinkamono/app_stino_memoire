@extends('layouts.app')

@section('page_title', 'Ajouter un Mouvement')
@section('page_description', 'Enregistrez une entrée ou sortie de stock')

@section('content')
<div class="max-w-2xl mx-auto">
    <!-- Header -->
    <div class="mb-8">
        <a href="{{ route('movements.index') }}" class="inline-flex items-center gap-2 text-blue-400 hover:text-blue-300 mb-4 font-semibold">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
            Retour aux mouvements
        </a>
        <h1 class="text-3xl font-bold mb-2">Enregistrer un mouvement</h1>
        <p class="text-slate-400">Ajouter une entrée ou une sortie de stock</p>
    </div>

    <!-- Form Card -->
    <div class="relative rounded-xl bg-gradient-to-br from-slate-800 to-slate-900 p-8 border border-slate-700 overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-br from-blue-500/5 to-transparent pointer-events-none"></div>
        <div class="relative">
            <form action="{{ route('movements.store') }}" method="POST" class="space-y-6">
                @csrf

                <!-- Article Select -->
                <div>
                    <label for="article_id" class="block text-sm font-semibold mb-2 text-white">Article <span class="text-red-400">*</span></label>
                    <select 
                        name="article_id" 
                        id="article_id"
                        class="w-full px-4 py-3 rounded-lg bg-slate-700/50 border border-slate-600 text-white focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 transition-all"
                        required
                    >
                        <option value="">Sélectionner un article</option>
                        @foreach(\App\Models\Article::all() as $article)
                            <option value="{{ $article->id }}" {{ old('article_id') == $article->id ? 'selected' : '' }}>
                                {{ $article->item_code }} - {{ $article->designation }}
                            </option>
                        @endforeach
                    </select>
                    @error('article_id') 
                        <p class="text-red-400 text-sm mt-1">{{ $message }}</p> 
                    @enderror
                </div>

                <!-- Transaction Date -->
                <div>
                    <label for="transaction_date" class="block text-sm font-semibold mb-2 text-white">Date <span class="text-red-400">*</span></label>
                    <input 
                        type="datetime-local" 
                        name="transaction_date" 
                        id="transaction_date" 
                        value="{{ old('transaction_date', now()->format('Y-m-d\TH:i')) }}"
                        class="w-full px-4 py-3 rounded-lg bg-slate-700/50 border border-slate-600 text-white focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 transition-all"
                        required
                    >
                    @error('transaction_date') 
                        <p class="text-red-400 text-sm mt-1">{{ $message }}</p> 
                    @enderror
                </div>

                <!-- Movement Type -->
                <div>
                    <label for="movement_type" class="block text-sm font-semibold mb-2 text-white">Type de mouvement <span class="text-red-400">*</span></label>
                    <select
                        name="movement_type"
                        id="movement_type"
                        class="w-full px-4 py-3 rounded-lg bg-slate-700/50 border border-slate-600 text-white focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 transition-all"
                        required
                    >
                        <option value="entree" {{ old('movement_type') === 'entree' ? 'selected' : '' }}>Entrée</option>
                        <option value="sortie" {{ old('movement_type') === 'sortie' ? 'selected' : '' }}>Sortie</option>
                    </select>
                    @error('movement_type')
                        <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Quantity -->
                <div>
                    <label for="quantity" class="block text-sm font-semibold mb-2 text-white">Quantité <span class="text-red-400">*</span>
                        <span class="text-xs text-slate-500">(saisir une valeur positive)</span>
                    </label>
                    <input 
                        type="number" 
                        name="quantity" 
                        id="quantity" 
                        value="{{ old('quantity') }}"
                        class="w-full px-4 py-3 rounded-lg bg-slate-700/50 border border-slate-600 text-white placeholder-slate-500 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 transition-all"
                        placeholder="0"
                        required
                    >
                    @error('quantity') 
                        <p class="text-red-400 text-sm mt-1">{{ $message }}</p> 
                    @enderror
                </div>

                <!-- Reference JDE -->
                <div>
                    <label for="reference_jde" class="block text-sm font-semibold mb-2 text-white">Référence JDE</label>
                    <input 
                        type="text" 
                        name="reference_jde" 
                        id="reference_jde" 
                        value="{{ old('reference_jde') }}"
                        class="w-full px-4 py-3 rounded-lg bg-slate-700/50 border border-slate-600 text-white placeholder-slate-500 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 transition-all"
                        placeholder="ex: JDE-12345"
                    >
                    @error('reference_jde') 
                        <p class="text-red-400 text-sm mt-1">{{ $message }}</p> 
                    @enderror
                </div>

                <!-- Production Tonnage -->
                <div>
                    <label for="production_tonnage" class="block text-sm font-semibold mb-2 text-white">Tonnage Production</label>
                    <input 
                        type="number" 
                        step="0.01"
                        name="production_tonnage" 
                        id="production_tonnage" 
                        value="{{ old('production_tonnage') }}"
                        class="w-full px-4 py-3 rounded-lg bg-slate-700/50 border border-slate-600 text-white placeholder-slate-500 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 transition-all"
                        placeholder="0"
                    >
                    @error('production_tonnage') 
                        <p class="text-red-400 text-sm mt-1">{{ $message }}</p> 
                    @enderror
                </div>

                <!-- Actions -->
                <div class="flex items-center justify-between gap-4 pt-6 border-t border-slate-700">
                    <a href="{{ route('movements.index') }}" class="px-6 py-3 rounded-lg bg-slate-700 hover:bg-slate-600 text-white font-semibold transition-colors">
                        Annuler
                    </a>
                    <button type="submit" class="px-6 py-3 rounded-lg bg-gradient-to-r from-blue-500 to-blue-600 hover:from-blue-600 hover:to-blue-700 text-white font-semibold transition-all shadow-lg">
                        Enregistrer le mouvement
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
