@extends('layouts.app')

@section('page_title', 'Modèles prédictifs')
@section('page_description', 'Liste des modèles IA déployés et leurs alertes liées.')

@section('content')
<div class="space-y-6">
    <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
        <div class="flex items-center justify-between mb-4">
            <div>
                <h3 class="text-lg font-semibold text-slate-900">Modèles prédictifs</h3>
                <p class="text-sm text-slate-500">Surveillance des modèles et de leur performance.</p>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200">
                <thead class="bg-slate-50 text-left text-xs uppercase tracking-wider text-slate-600">
                    <tr>
                        <th class="px-4 py-3">Type</th>
                        <th class="px-4 py-3">Version</th>
                        <th class="px-4 py-3">Entraîné le</th>
                        <th class="px-4 py-3">Accuracy</th>
                        <th class="px-4 py-3">Alertes actives</th>
                        <th class="px-4 py-3">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 bg-white">
                    @forelse($modeles as $modele)
                        <tr>
                            <td class="px-4 py-3">{{ $modele->type }}</td>
                            <td class="px-4 py-3">{{ $modele->version ?? 'N/A' }}</td>
                            <td class="px-4 py-3">{{ $modele->date_entraînement?->format('Y-m-d') ?? 'N/A' }}</td>
                            <td class="px-4 py-3">{{ number_format($modele->accuracy * 100, 1) }}%</td>
                            <td class="px-4 py-3">{{ $modele->alertes_count }}</td>
                            <td class="px-4 py-3">
                                <a href="{{ route('modeles-predictifs.show', $modele) }}" class="text-orange-600 hover:text-orange-700 font-semibold">Voir</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-6 text-center text-slate-500">Aucun modèle prédit trouvé.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
