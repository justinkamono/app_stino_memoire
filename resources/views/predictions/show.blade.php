@extends('layouts.app')

@section('page_title', 'Détails de la Prédiction')
@section('page_description', 'Résultats de l\'analyse IA')

@section('content')
<div class="max-w-2xl">
    <div class="glass-card p-8 rounded-2xl border border-white/15">
        <h1 class="text-2xl font-bold mb-6 text-white">Détails de la prédiction</h1>

        <div class="space-y-4">
            <div>
                <label class="block text-sm font-medium text-white/80">Article</label>
                <p class="mt-1 text-sm text-white/90">{{ $prediction->article->designation }} ({{ $prediction->article->item_code }})</p>
            </div>

            <div>
                <label class="block text-sm font-medium text-white/80">Date de prédiction</label>
                <p class="mt-1 text-sm text-white/90">{{ $prediction->prediction_date->format('d/m/Y') }}</p>
            </div>

            <div>
                <label class="block text-sm font-medium text-white/80">Période cible</label>
                <p class="mt-1 text-sm text-white/90">{{ $prediction->target_period->format('d/m/Y') }}</p>
            </div>

            <div>
                <label class="block text-sm font-medium text-white/80">Demande prédite</label>
                <p class="mt-1 text-sm text-white/90">{{ $prediction->predicted_demand }}</p>
            </div>

            <div>
                <label class="block text-sm font-medium text-white/80">Point de réapprovisionnement suggéré</label>
                <p class="mt-1 text-sm text-white/90">{{ $prediction->suggested_reorder_point }}</p>
            </div>

            <div>
                <label class="block text-sm font-medium text-white/80">EOQ suggéré</label>
                <p class="mt-1 text-sm text-white/90">{{ $prediction->suggested_eoq }}</p>
            </div>

            <div>
                <label class="block text-sm font-medium text-white/80">Score de confiance</label>
                <p class="mt-1 text-sm text-white/90">{{ $prediction->confidence_score }}%</p>
            </div>
        </div>

        <div class="mt-6 flex items-center justify-between">
            <a href="{{ route('predictions.index') }}" class="bg-white/10 hover:bg-white/20 text-white font-bold py-2 px-4 rounded-lg border border-white/20">
                Retour à la liste
            </a>
            <div class="space-x-2">
                <a href="{{ route('predictions.edit', $prediction) }}" class="bg-yellow-500 hover:bg-yellow-600 text-white font-bold py-2 px-4 rounded-lg">
                    Modifier
                </a>
                <form action="{{ route('predictions.destroy', $prediction) }}" method="POST" class="inline" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette prédiction ?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="bg-red-500 hover:bg-red-600 text-white font-bold py-2 px-4 rounded-lg">
                        Supprimer
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection