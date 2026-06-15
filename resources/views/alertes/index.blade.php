@extends('layouts.app')

@section('page_title', 'Alertes de rupture')
@section('page_description', 'Liste des alertes de rupture générées par les modèles prédictifs.')

@section('content')
<div class="space-y-6">
    <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
        <div class="flex items-center justify-between mb-4">
            <div>
                <h3 class="text-lg font-semibold text-slate-900">Alertes de rupture</h3>
                <p class="text-sm text-slate-500">Surveillance des articles en risque de rupture.</p>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200">
                <thead class="bg-slate-50 text-left text-xs uppercase tracking-wider text-slate-600">
                    <tr>
                        <th class="px-4 py-3">Code Article</th>
                        <th class="px-4 py-3">Désignation</th>
                        <th class="px-4 py-3">Entrepôt</th>
                        <th class="px-4 py-3">Stock Actuel</th>
                        <th class="px-4 py-3">ROP</th>
                        <th class="px-4 py-3">Statut</th>
                        <th class="px-4 py-3">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 bg-white">
                    @forelse($alertes as $stock)
                        <tr>
                            <td class="px-4 py-3 font-medium text-slate-900">{{ $stock->article_code }}</td>
                            <td class="px-4 py-3">{{ $stock->designation }}</td>
                            <td class="px-4 py-3">{{ $stock->warehouse }}</td>
                            <td class="px-4 py-3 font-bold {{ $stock->stock_on_hand <= 0 ? 'text-red-600' : 'text-amber-600' }}">{{ $stock->stock_on_hand }}</td>
                            <td class="px-4 py-3">{{ $stock->calculated_reorder_point }}</td>
                            <td class="px-4 py-3">
                                @php $statut = $stock->statut_dashboard; @endphp
                                <span class="px-2.5 py-1 text-xs font-bold rounded-full {{ $statut['color'] ?? 'bg-slate-100 text-slate-700' }}">
                                    {{ $statut['label'] ?? 'Inconnu' }}
                                </span>
                            </td>
                            <td class="px-4 py-3">
                                <a href="{{ route('stocks.show', $stock->id) }}" class="text-orange-600 hover:text-orange-700 font-semibold">Détails</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-6 text-center text-slate-500">Aucun article en rupture.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-6">
            {{ $alertes->links() }}
        </div>
    </div>
</div>
@endsection
