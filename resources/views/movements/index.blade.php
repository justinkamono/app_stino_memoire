@extends('layouts.app')

@section('page_title', 'Mouvements de Stock')
@section('page_description', 'Historique des entrées et sorties')

@section('content')
<div class="space-y-6 animate-slideUp">
    <!-- HEADER ACTION -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-bold text-slate-900">Mouvements de Stock</h1>
            <p class="text-slate-600 mt-2">{{ $movements->total() }} mouvement(s) enregistré(s)</p>
        </div>
        <a href="{{ route('movements.create') }}" class="btn-primary btn-lg shadow-lg">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Ajouter un Mouvement
        </a>
    </div>

    <!-- MOVEMENT FILTERS -->
    <div class="card overflow-hidden bg-slate-800/70 border border-slate-700">
        <div class="px-8 py-6">
            <form action="{{ route('movements.index') }}" method="GET" class="grid gap-4 lg:grid-cols-5">
                <div class="space-y-2">
                    <label for="search" class="text-sm font-semibold text-slate-200">Rechercher</label>
                    <input type="text" name="search" id="search" value="{{ request('search') }}" placeholder="Article, code..." class="w-full rounded-lg border border-slate-600 bg-slate-900/80 px-4 py-3 text-sm text-white focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20" />
                </div>

                <div class="space-y-2">
                    <label for="article_id" class="text-sm font-semibold text-slate-200">Article</label>
                    <select name="article_id" id="article_id" class="w-full rounded-lg border border-slate-600 bg-slate-900/80 px-4 py-3 text-sm text-white focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                        <option value="">Tous les articles</option>
                        @foreach($articles as $article)
                            <option value="{{ $article->id }}" {{ request('article_id') == $article->id ? 'selected' : '' }}>{{ $article->item_code }} - {{ $article->designation }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="space-y-2">
                    <label for="movement_type" class="text-sm font-semibold text-slate-200">Type</label>
                    <select name="movement_type" id="movement_type" class="w-full rounded-lg border border-slate-600 bg-slate-900/80 px-4 py-3 text-sm text-white focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                        <option value="">Tous</option>
                        <option value="entree" {{ request('movement_type') === 'entree' ? 'selected' : '' }}>Entrée</option>
                        <option value="sortie" {{ request('movement_type') === 'sortie' ? 'selected' : '' }}>Sortie</option>
                    </select>
                </div>

                <div class="space-y-2">
                    <label for="date_from" class="text-sm font-semibold text-slate-200">Date début</label>
                    <input type="date" name="date_from" id="date_from" value="{{ request('date_from') }}" class="w-full rounded-lg border border-slate-600 bg-slate-900/80 px-4 py-3 text-sm text-white focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20" />
                </div>

                <div class="space-y-2">
                    <label for="date_to" class="text-sm font-semibold text-slate-200">Date fin</label>
                    <input type="date" name="date_to" id="date_to" value="{{ request('date_to') }}" class="w-full rounded-lg border border-slate-600 bg-slate-900/80 px-4 py-3 text-sm text-white focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20" />
                </div>

                <div class="lg:col-span-5 flex items-end justify-end gap-2">
                    <a href="{{ route('movements.index') }}" class="inline-flex items-center justify-center rounded-lg border border-slate-600 bg-slate-900/80 px-4 py-3 text-sm font-semibold text-slate-200 hover:bg-slate-800">Réinitialiser</a>
                    <button type="submit" class="btn-primary btn-sm">Appliquer</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MOVEMENTS TABLE CARD -->
    <div class="card overflow-hidden">
        <!-- Table Header -->
        <div class="px-8 py-6 border-b border-slate-200 bg-gradient-to-r from-blue-50 to-transparent">
            <p class="text-sm font-bold text-slate-900 uppercase tracking-widest">
                {{ $movements->count() }} mouvement{{ $movements->count() !== 1 ? 's' : '' }}
            </p>
        </div>

        <!-- Responsive Table -->
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-slate-200 bg-slate-50">
                        <th class="text-left py-4 px-6 font-bold text-slate-900">Date</th>
                        <th class="text-left py-4 px-6 font-bold text-slate-900">Article</th>
                        <th class="text-right py-4 px-6 font-bold text-slate-900">Quantité</th>
                        <th class="text-left py-4 px-6 font-bold text-slate-900">Référence JDE</th>
                        <th class="text-center py-4 px-6 font-bold text-slate-900">Type</th>
                        <th class="text-left py-4 px-6 font-bold text-slate-900">Production</th>
                        <th class="text-right py-4 px-6 font-bold text-slate-900">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @forelse($movements as $movement)
                    <tr class="hover:bg-slate-50 transition-colors group">
                        <td class="py-4 px-6">
                            <p class="font-bold text-slate-900">{{ $movement->transaction_date->format('d/m/Y H:i') }}</p>
                            <p class="text-xs text-slate-600 mt-1">{{ $movement->transaction_date->diffForHumans() }}</p>
                        </td>
                        <td class="py-4 px-6">
                            <a href="{{ route('articles.show', $movement->article) }}" class="text-orange-600 hover:text-orange-700 font-bold transition-colors">
                                {{ $movement->article->item_code }}
                            </a>
                            <p class="text-xs text-slate-600 mt-1 truncate">{{ $movement->article->designation }}</p>
                        </td>
                        <td class="py-4 px-6 text-right">
                            <p class="font-bold text-slate-900">{{ $movement->movement_type === 'entree' ? ('+' . $movement->quantity) : ('-' . $movement->quantity) }}</p>
                            <p class="text-xs text-slate-600">unités</p>
                        </td>
                        <td class="py-4 px-6">
                            <p class="text-slate-600 font-mono text-xs">{{ $movement->reference_jde }}</p>
                        </td>
                        <td class="py-4 px-6 text-center">
                            @if($movement->movement_type === 'entree')
                                <span class="badge-success inline-flex items-center gap-1 text-xs">
                                    <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M12 7a1 1 0 110-2h5a1 1 0 011 1v5a1 1 0 11-2 0V9.414l-4.293 4.293a1 1 0 01-1.414-1.414L13.586 8H12z" clip-rule="evenodd"/></path></svg>
                                    Entrée
                                </span>
                            @else
                                <span class="badge-danger inline-flex items-center gap-1 text-xs">
                                    <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M3 10a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1z" clip-rule="evenodd"/></path></svg>
                                    Sortie
                                </span>
                            @endif
                        </td>
                        <td class="py-4 px-6">
                            <p class="text-slate-600 text-sm">{{ $movement->production_tonnage ? number_format($movement->production_tonnage, 2) . ' T' : '-' }}</p>
                        </td>
                        <td class="py-4 px-6 text-right">
                            <div class="flex items-center justify-end gap-2 opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                                <a href="{{ route('movements.edit', $movement) }}" class="p-2 rounded-lg hover:bg-blue-50 text-blue-600 hover:text-blue-700 transition-all duration-300" title="Modifier">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                    </svg>
                                </a>
                                <form action="{{ route('movements.destroy', $movement) }}" method="POST" style="display:inline;" onsubmit="return confirm('Êtes-vous sûr ?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-2 rounded-lg hover:bg-red-50 text-red-600 hover:text-red-700 transition-all duration-300" title="Supprimer">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                        </svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="py-16 text-center">
                            <div class="flex flex-col items-center justify-center space-y-4">
                                <div class="w-16 h-16 rounded-2xl bg-slate-100 flex items-center justify-center">
                                    <svg class="w-8 h-8 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4"/>
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-slate-900 font-bold text-lg">Aucun mouvement enregistré</p>
                                    <p class="text-slate-600 text-sm mt-1">Commencez par enregistrer le premier mouvement</p>
                                </div>
                                <a href="{{ route('movements.create') }}" class="btn-primary mt-4">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                    </svg>
                                    Créer un mouvement
                                </a>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="px-8 py-4 border-t border-slate-200 bg-slate-50 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <p class="text-sm text-slate-500">Affichage de {{ $movements->firstItem() ?: 0 }} à {{ $movements->lastItem() ?: 0 }} sur {{ $movements->total() }} mouvements</p>
            <div>
                {{ $movements->links() }}
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        fetch('/api/movements/chart-data')
            .then(response => response.json())
            .then(data => {
                const ctx = document.getElementById('movementsChart').getContext('2d');
                const chart = new Chart(ctx, {
                    type: 'line',
                    data: {
                        labels: data.labels,
                        datasets: data.datasets
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: true,
                        plugins: {
                            legend: {
                                display: true,
                                position: 'top',
                                labels: {
                                    usePointStyle: true,
                                    padding: 15,
                                    font: {
                                        size: 12,
                                        weight: 'bold'
                                    },
                                    color: '#1e293b'
                                }
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                title: {
                                    display: true,
                                    text: 'Quantité (unités)'
                                },
                                ticks: {
                                    color: '#64748b'
                                },
                                grid: {
                                    color: '#e2e8f0',
                                    drawBorder: false
                                }
                            },
                            x: {
                                ticks: {
                                    color: '#64748b',
                                    maxRotation: 45,
                                    minRotation: 0
                                },
                                grid: {
                                    display: false,
                                    drawBorder: false
                                }
                            }
                        }
                    }
                });
            })
            .catch(error => console.error('Erreur lors du chargement des données:', error));
    });
</script>
@endsection
