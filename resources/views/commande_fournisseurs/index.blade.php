@extends('layouts.app')

@section('page_title', 'Commandes fournisseurs')
@section('page_description', 'Liste des commandes passées aux fournisseurs.')

@section('content')
<div class="space-y-6">
    <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
        <div class="flex items-center justify-between mb-4">
            <div>
                <h3 class="text-lg font-semibold text-slate-900">Commandes fournisseurs</h3>
                <p class="text-sm text-slate-500">Suivi des commandes entrantes et de leur statut.</p>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200">
                <thead class="bg-slate-50 text-left text-xs uppercase tracking-wider text-slate-600">
                    <tr>
                        <th class="px-4 py-3">Commande</th>
                        <th class="px-4 py-3">Fournisseur</th>
                        <th class="px-4 py-3">Article</th>
                        <th class="px-4 py-3">Quantité</th>
                        <th class="px-4 py-3">Date commande</th>
                        <th class="px-4 py-3">Statut</th>
                        <th class="px-4 py-3">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 bg-white">
                    @forelse($commandes as $commande)
                        <tr>
                            <td class="px-4 py-3 font-medium text-slate-900">{{ $commande->commande_id }}</td>
                            <td class="px-4 py-3">{{ $commande->fournisseur->nom ?? 'N/A' }}</td>
                            <td class="px-4 py-3">{{ $commande->article->designation ?? 'N/A' }}</td>
                            <td class="px-4 py-3">{{ $commande->quantite_commandee }}</td>
                            <td class="px-4 py-3">{{ $commande->date_commande?->format('Y-m-d') }}</td>
                            <td class="px-4 py-3">{{ $commande->statut }}</td>
                            <td class="px-4 py-3">
                                <a href="{{ route('commande-fournisseurs.show', $commande) }}" class="text-orange-600 hover:text-orange-700 font-semibold">Voir</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-6 text-center text-slate-500">Aucune commande trouvée.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-6">
            {{ $commandes->links() }}
        </div>
    </div>
</div>
@endsection
