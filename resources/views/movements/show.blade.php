@extends('layouts.app')

@section('page_title', 'Détails du Mouvement')
@section('page_description', 'Informations complètes de ce mouvement')

@section('content')
<div class="max-w-2xl">
    <div class="glass-card p-8 rounded-2xl border border-white/15">
        <h1 class="text-2xl font-bold mb-6 text-white">Détails du mouvement</h1>

        <div class="space-y-4">
            <div>
                <label class="block text-sm font-medium text-white/80">Article</label>
                <p class="mt-1 text-sm text-white/90">{{ $movement->article->designation }} ({{ $movement->article->item_code }})</p>
            </div>

            <div>
                <label class="block text-sm font-medium text-white/80">Type de mouvement</label>
                <p class="mt-1 text-sm text-white/90">{{ $movement->movement_type === 'entree' ? 'Entrée' : 'Sortie' }}</p>
            </div>

            <div>
                <label class="block text-sm font-medium text-white/80">Quantité</label>
                <p class="mt-1 text-sm text-white/90">{{ $movement->movement_type === 'entree' ? ('+' . $movement->quantity) : ('-' . $movement->quantity) }}</p>
            </div>

            <div>
                <label class="block text-sm font-medium text-white/80">Date de transaction</label>
                <p class="mt-1 text-sm text-white/90">{{ $movement->transaction_date->format('d/m/Y') }}</p>
            </div>

            <div>
                <label class="block text-sm font-medium text-white/80">Tonnage de production</label>
                <p class="mt-1 text-sm text-white/90">{{ $movement->production_tonnage ?? 'N/A' }}</p>
            </div>

            <div>
                <label class="block text-sm font-medium text-white/80">Référence JDE</label>
                <p class="mt-1 text-sm text-white/90">{{ $movement->reference_jde ?? 'N/A' }}</p>
            </div>
        </div>

        <div class="mt-6 flex items-center justify-between">
            <a href="{{ route('movements.index') }}" class="bg-white/10 hover:bg-white/20 text-white font-bold py-2 px-4 rounded-lg border border-white/20">
                Retour à la liste
            </a>
            <div class="space-x-2">
                <a href="{{ route('movements.edit', $movement) }}" class="bg-yellow-500 hover:bg-yellow-600 text-white font-bold py-2 px-4 rounded-lg">
                    Modifier
                </a>
                <form action="{{ route('movements.destroy', $movement) }}" method="POST" class="inline" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce mouvement ?')">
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