@extends('layouts.app')

@section('page_title', 'Articles & Catalogue')
@section('page_description', 'Gestion complète de votre inventaire')

@section('content')
<div class="space-y-6 animate-slideUp">
    <!-- HEADER ACTION -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-bold text-slate-900">Articles & Catalogue</h1>
            <p class="text-slate-600 mt-2">Gestion complète de {{ $articles->count() }} article(s)</p>
        </div>
        <div class="flex items-center gap-3">
            <!-- Bouton Supprimer sélection (caché par défaut) -->
            <form id="deleteSelectedForm" action="{{ route('articles.destroyMultiple') }}" method="POST" style="display:none;" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer les articles sélectionnés ? Cette action est irréversible.');">
                @csrf
                @method('POST')
                <input type="hidden" id="selectedIds" name="ids" value="">
                <button type="submit" class="btn-danger inline-flex items-center gap-2" id="deleteBtn">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                    </svg>
                    <span id="deleteCount">Supprimer</span>
                </button>
            </form>
            <div class="flex gap-2">
                <a href="{{ route('articles.export.excel') }}" class="btn-primary inline-flex items-center gap-2" title="Exporter en Excel">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    Excel
                </a>
                <a href="{{ route('articles.export.csv') }}" class="btn-secondary inline-flex items-center gap-2" title="Exporter en CSV">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    CSV
                </a>
                <a href="{{ route('articles.import.show') }}" class="btn-secondary inline-flex items-center gap-2" title="Importer des données">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m0-16l6 6m-6-6l-6 6m6 6l6-6m-6 6l-6-6"/>
                    </svg>
                    Importer
                </a>
            </div>
            <a href="{{ route('articles.create') }}" class="btn-primary btn-lg shadow-lg">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                Ajouter un Article
            </a>
        </div>
    </div>

    <!-- SEARCH BAR -->
    <div class="card p-6">
        <form method="GET" action="{{ route('articles.index') }}" class="flex items-center gap-2">
            <div class="flex-1 relative">
                <svg class="w-5 h-5 absolute left-3 top-1/2 transform -translate-y-1/2 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
                <input 
                    type="text" 
                    name="search" 
                    placeholder="Rechercher par code, désignation ou catégorie..." 
                    value="{{ $search }}"
                    class="w-full pl-10 pr-4 py-2 rounded-lg border border-slate-300 focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-all"
                />
            </div>
            <button 
                type="submit" 
                class="px-6 py-2 rounded-lg bg-blue-600 text-white hover:bg-blue-700 transition-colors font-medium"
            >
                Rechercher
            </button>
            @if($search)
            <a 
                href="{{ route('articles.index') }}" 
                class="px-6 py-2 rounded-lg bg-slate-200 text-slate-700 hover:bg-slate-300 transition-colors font-medium"
            >
                Réinitialiser
            </a>
            @endif
        </form>
    </div>

    <!-- ARTICLES TABLE CARD -->
    <div class="card overflow-hidden">
        <!-- Table Header -->
        <div class="px-8 py-6 border-b border-slate-200 bg-gradient-to-r from-blue-50 to-transparent">
            <p class="text-sm font-bold text-slate-900 uppercase tracking-widest">
                {{ $articles->count() }} article{{ $articles->count() !== 1 ? 's' : '' }}
            </p>
        </div>

        <!-- Responsive Table -->
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-slate-200 bg-slate-50">
                        <th class="text-center py-4 px-6 font-bold text-slate-900 w-12">
                            <input type="checkbox" id="selectAll" class="w-4 h-4 rounded cursor-pointer" title="Sélectionner tous">
                        </th>
                        <th class="text-left py-4 px-6 font-bold text-slate-900">Code & Désignation</th>
                        <th class="text-center py-4 px-6 font-bold text-slate-900">Catégorie</th>
                        <th class="text-right py-4 px-6 font-bold text-slate-900">Stock</th>
                        <th class="text-right py-4 px-6 font-bold text-slate-900">Prix Unit.</th>
                        <th class="text-center py-4 px-6 font-bold text-slate-900">Délai</th>
                        <th class="text-center py-4 px-6 font-bold text-slate-900">Mouvements</th>
                        <th class="text-left py-4 px-6 font-bold text-slate-900">Recommandation IA</th>
                        <th class="text-right py-4 px-6 font-bold text-slate-900">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @forelse($articles as $article)
                    <tr class="hover:bg-slate-50 transition-colors group article-row" data-article-id="{{ $article->id }}">
                        <td class="py-4 px-6 text-center">
                            <input type="checkbox" class="article-checkbox w-4 h-4 rounded cursor-pointer" data-article-id="{{ $article->id }}">
                        </td>
                        <td class="py-4 px-6">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-lg bg-gradient-to-br from-orange-100 to-orange-50 text-orange-600 flex items-center justify-center flex-shrink-0 border border-orange-200">
                                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M3 4a1 1 0 011-1h12a1 1 0 011 1v2a1 1 0 01-1 1H4a1 1 0 01-1-1V4zM3 10a1 1 0 011-1h12a1 1 0 011 1v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6zM9 13a1 1 0 100-2 1 1 0 000 2z"/>
                                    </svg>
                                </div>
                                <div>
                                    <p class="font-bold text-slate-900">{{ $article->item_code }}</p>
                                    <p class="text-xs text-slate-600 mt-1 truncate">{{ $article->designation }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="py-4 px-6 text-center">
                            @if($article->category === 'A')
                                <span class="badge-warning">Catégorie {{ $article->category }}</span>
                            @elseif($article->category === 'B')
                                <span class="badge-info">Catégorie {{ $article->category }}</span>
                            @else
                                <span class="badge-success">Catégorie {{ $article->category }}</span>
                            @endif
                        </td>
                        <td class="py-4 px-6 text-right">
                            <p class="font-bold text-slate-900">{{ number_format($article->current_stock) }}</p>
                            <p class="text-xs text-slate-600">unités</p>
                        </td>
                        <td class="py-4 px-6 text-right">
                            <p class="font-bold text-orange-600">{{ number_format($article->unit_price, 2) }}$</p>
                        </td>
                        <td class="py-4 px-6 text-center">
                            <div class="flex flex-col items-center">
                                <p class="font-bold text-slate-900">{{ $article->lead_time_days }}</p>
                                <p class="text-xs text-slate-600">jours</p>
                            </div>
                        </td>
                        <td class="py-4 px-6 text-center">
                            <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-blue-100 text-blue-700 text-xs font-semibold border border-blue-200">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4"/>
                                </svg>
                                {{ $article->movements_count ?? 0 }}
                            </span>
                        </td>
                        <td class="py-4 px-6">
                            @php
                                $pred = $article->predictions->first();
                                $stock = $article->stockRecord;
                                $rupture = $stock
                                    ? $stock->isRuptureImminente()
                                    : ($article->current_stock <= ($article->safety_stock ?? 0));
                            @endphp
                            @if($rupture)
                                <span class="inline-flex items-center gap-1 px-2 py-1 rounded-full bg-red-100 text-red-800 text-xs font-bold border border-red-200 mb-1">
                                    Rupture Imminente
                                </span>
                            @endif
                            @if($pred)
                                <p class="text-xs text-slate-600">Demande: <strong class="text-emerald-700">{{ $pred->predicted_demand }} u</strong></p>
                                <p class="text-xs text-slate-600 mt-0.5">EOQ: {{ $pred->suggested_eoq }} u</p>
                            @elseif($stock && $stock->ai_predicted_demand > 0)
                                <p class="text-xs text-slate-600">Demande IA: <strong class="text-emerald-700">{{ number_format($stock->ai_predicted_demand, 0) }}</strong></p>
                            @else
                                <a href="{{ route('articles.show', $article) }}" class="text-xs font-semibold text-orange-600 hover:text-orange-700">Analyser →</a>
                            @endif
                        </td>
                        <td class="py-4 px-6 text-right">
                            <div class="flex items-center justify-end gap-2 opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                                <a href="{{ route('articles.show', $article) }}" class="p-2 rounded-lg hover:bg-blue-50 text-blue-600 hover:text-blue-700 transition-all duration-300" title="Voir">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                    </svg>
                                </a>
                                <a href="{{ route('articles.edit', $article) }}" class="p-2 rounded-lg hover:bg-orange-50 text-orange-600 hover:text-orange-700 transition-all duration-300" title="Modifier">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                    </svg>
                                </a>
                                <form action="{{ route('articles.destroy', $article) }}" method="POST" style="display:inline;" onsubmit="return confirm('Êtes-vous sûr ?');">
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
                        <td colspan="9" class="py-16 text-center">
                            <div class="flex flex-col items-center justify-center space-y-4">
                                <div class="w-16 h-16 rounded-2xl bg-slate-100 flex items-center justify-center">
                                    <svg class="w-8 h-8 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-slate-900 font-bold text-lg">Aucun article créé</p>
                                    <p class="text-slate-600 text-sm mt-1">Commencez par créer votre premier article</p>
                                </div>
                                <a href="{{ route('articles.create') }}" class="btn-primary mt-4">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                    </svg>
                                    Créer un article
                                </a>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const selectAllCheckbox = document.getElementById('selectAll');
        const checkboxes = document.querySelectorAll('.article-checkbox');
        const deleteForm = document.getElementById('deleteSelectedForm');
        const deleteBtn = document.getElementById('deleteBtn');
        const deleteCount = document.getElementById('deleteCount');
        const selectedIds = document.getElementById('selectedIds');

        // Sélectionner tous les articles
        selectAllCheckbox.addEventListener('change', function() {
            checkboxes.forEach(checkbox => {
                checkbox.checked = this.checked;
            });
            updateDeleteButton();
        });

        // Chaque checkbox change
        checkboxes.forEach(checkbox => {
            checkbox.addEventListener('change', function() {
                updateSelectAllCheckbox();
                updateDeleteButton();
            });
        });

        function updateSelectAllCheckbox() {
            const allChecked = Array.from(checkboxes).every(cb => cb.checked);
            const someChecked = Array.from(checkboxes).some(cb => cb.checked);
            selectAllCheckbox.checked = allChecked;
            selectAllCheckbox.indeterminate = someChecked && !allChecked;
        }

        function updateDeleteButton() {
            const selectedCount = Array.from(checkboxes).filter(cb => cb.checked).length;
            
            if (selectedCount > 0) {
                deleteForm.style.display = 'inline';
                deleteCount.textContent = `Supprimer (${selectedCount})`;
                
                // Récupère les IDs des articles sélectionnés
                const ids = Array.from(checkboxes)
                    .filter(cb => cb.checked)
                    .map(cb => cb.dataset.articleId)
                    .join(',');
                selectedIds.value = ids;
            } else {
                deleteForm.style.display = 'none';
            }
        }
    });
</script>
@endsection
