@extends('layouts.app')

@section('content')
<div class="max-w-2xl">
    <div class="glass-card p-8 rounded-2xl border border-white/15">
        <h1 class="text-2xl font-bold mb-6 text-white">Modifier la prédiction</h1>

        <form action="{{ route('predictions.update', $prediction) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label for="article_id" class="block text-sm font-medium text-white/80">Article</label>
                <select name="article_id" id="article_id" class="mt-1 block w-full rounded-lg bg-white/10 border border-white/20 text-white focus:border-blue-400 focus:ring-0" required>
                    @foreach($articles as $article)
                        <option value="{{ $article->id }}" {{ old('article_id', $prediction->article_id) == $article->id ? 'selected' : '' }}>
                            {{ $article->designation }} ({{ $article->item_code }})
                        </option>
                    @endforeach
                </select>
                @error('article_id') <p class="text-red-400 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="mb-4">
                <label for="prediction_date" class="block text-sm font-medium text-white/80">Date de prédiction</label>
                <input type="date" name="prediction_date" id="prediction_date" value="{{ old('prediction_date', $prediction->prediction_date->format('Y-m-d')) }}" class="mt-1 block w-full rounded-lg bg-white/10 border border-white/20 text-white placeholder-white/50 focus:border-blue-400 focus:ring-0" required>
                @error('prediction_date') <p class="text-red-400 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="mb-4">
                <label for="target_period" class="block text-sm font-medium text-white/80">Période cible</label>
                <input type="date" name="target_period" id="target_period" value="{{ old('target_period', $prediction->target_period->format('Y-m-d')) }}" class="mt-1 block w-full rounded-lg bg-white/10 border border-white/20 text-white placeholder-white/50 focus:border-blue-400 focus:ring-0" required>
                @error('target_period') <p class="text-red-400 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="mb-4">
                <label for="predicted_demand" class="block text-sm font-medium text-white/80">Demande prédite</label>
                <input type="number" name="predicted_demand" id="predicted_demand" value="{{ old('predicted_demand', $prediction->predicted_demand) }}" class="mt-1 block w-full rounded-lg bg-white/10 border border-white/20 text-white placeholder-white/50 focus:border-blue-400 focus:ring-0" required>
                @error('predicted_demand') <p class="text-red-400 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="mb-4">
                <label for="suggested_reorder_point" class="block text-sm font-medium text-white/80">Point de réapprovisionnement suggéré</label>
                <input type="number" name="suggested_reorder_point" id="suggested_reorder_point" value="{{ old('suggested_reorder_point', $prediction->suggested_reorder_point) }}" class="mt-1 block w-full rounded-lg bg-white/10 border border-white/20 text-white placeholder-white/50 focus:border-blue-400 focus:ring-0" required>
                @error('suggested_reorder_point') <p class="text-red-400 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="mb-4">
                <label for="suggested_eoq" class="block text-sm font-medium text-white/80">EOQ suggéré (Economic Order Quantity)</label>
                <input type="number" name="suggested_eoq" id="suggested_eoq" value="{{ old('suggested_eoq', $prediction->suggested_eoq) }}" class="mt-1 block w-full rounded-lg bg-white/10 border border-white/20 text-white placeholder-white/50 focus:border-blue-400 focus:ring-0" required>
                @error('suggested_eoq') <p class="text-red-400 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="mb-4">
                <label for="confidence_score" class="block text-sm font-medium text-white/80">Score de confiance (%)</label>
                <input type="number" min="0" max="100" name="confidence_score" id="confidence_score" value="{{ old('confidence_score', $prediction->confidence_score) }}" class="mt-1 block w-full rounded-lg bg-white/10 border border-white/20 text-white placeholder-white/50 focus:border-blue-400 focus:ring-0" required>
                @error('confidence_score') <p class="text-red-400 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="flex items-center justify-between">
                <a href="{{ route('predictions.index') }}" class="bg-white/10 hover:bg-white/20 text-white font-bold py-2 px-4 rounded-lg border border-white/20">
                    Annuler
                </a>
                <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 px-4 rounded-lg">
                    Modifier la prédiction
                </button>
            </div>
        </form>
    </div>
</div>
@endsection