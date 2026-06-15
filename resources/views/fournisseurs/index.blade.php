@extends('layouts.app')

@section('page_title', 'Fournisseurs')
@section('page_description', 'Liste des fournisseurs et commandes associées.')

@section('content')
<div class="space-y-6">
    <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
        <div class="flex items-center justify-between mb-4">
            <div>
                <h3 class="text-lg font-semibold text-slate-900">Fournisseurs</h3>
                <p class="text-sm text-slate-500">Gestion des fournisseurs et de leur fiabilité.</p>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200">
                <thead class="bg-slate-50 text-left text-xs uppercase tracking-wider text-slate-600">
                    <tr>
                        <th class="px-4 py-3">Nom</th>
                        <th class="px-4 py-3">Pays</th>
                        <th class="px-4 py-3">Port de transit</th>
                        <th class="px-4 py-3">Délai moyen</th>
                        <th class="px-4 py-3">Commandes</th>
                        <th class="px-4 py-3">Fiabilité</th>
                        <th class="px-4 py-3">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 bg-white">
                    @forelse($fournisseurs as $fournisseur)
                        <tr>
                            <td class="px-4 py-3 font-medium text-slate-900">{{ $fournisseur->nom }}</td>
                            <td class="px-4 py-3">{{ $fournisseur->pays_origine ?? 'N/A' }}</td>
                            <td class="px-4 py-3">{{ $fournisseur->port_transit ?? 'N/A' }}</td>
                            <td class="px-4 py-3">{{ $fournisseur->delai_moyen }} jours</td>
                            <td class="px-4 py-3">{{ $fournisseur->commandes_count }}</td>
                            <td class="px-4 py-3">{{ number_format($fournisseur->getTauxFiabilite() * 100, 0) }}%</td>
                            <td class="px-4 py-3">
                                <a href="{{ route('fournisseurs.show', $fournisseur) }}" class="text-orange-600 hover:text-orange-700 font-semibold">Voir</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-6 text-center text-slate-500">Aucun fournisseur trouvé.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
