@extends('layouts.app')

@section('content')
<div class="space-y-8">
    <!-- HEADER -->
    <div class="relative overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-r from-yellow-500/20 to-transparent rounded-xl blur-xl"></div>
        <div class="relative bg-gradient-to-r from-slate-800 to-slate-900 rounded-xl p-8 border border-yellow-500/30">
            <div class="flex items-start justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-white mb-2">Simulateur de Production</h1>
                    <p class="text-slate-400">Analysez l'impact d'une augmentation de production sur vos stocks</p>
                </div>
                <svg class="w-16 h-16 text-yellow-400/30" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                </svg>
            </div>
        </div>
    </div>

    <!-- FORM SECTION -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Paramètres -->
        <div class="bg-gradient-to-br from-slate-800 to-slate-900 rounded-xl p-8 border border-slate-700 h-fit">
            <h3 class="text-xl font-bold text-white mb-6">Paramètres</h3>
            
            <form id="simulationForm" class="space-y-6">
                @csrf
                
                <div>
                    <label class="block text-sm font-semibold text-slate-200 mb-4">
                        <span class="flex items-center gap-2">
                            <svg class="w-4 h-4 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M12 7a1 1 0 110-2h.01a1 1 0 110 2H12zm-2 2a1 1 0 100-2 1 1 0 000 2zm4 0a1 1 0 100-2 1 1 0 000 2zm3-5a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V4zM7 9a2 2 0 11-4 0 2 2 0 014 0z" clip-rule="evenodd"/>
                            </svg>
                            Augmentation de production (%)
                        </span>
                    </label>
                    <input 
                        type="range" 
                        id="percentageSlider" 
                        min="0.1" 
                        max="100" 
                        step="0.1" 
                        value="15"
                        class="w-full h-2 bg-slate-700 rounded-lg appearance-none cursor-pointer accent-yellow-500"
                    >
                    <div class="flex items-center justify-between mt-3 pt-3 border-t border-slate-700">
                        <span class="text-slate-400 text-sm">Valeur:</span>
                        <div class="flex items-center gap-2">
                            <input 
                                type="number" 
                                id="percentageInput" 
                                min="0.1" 
                                max="500" 
                                step="0.1" 
                                value="15"
                                class="w-20 rounded-lg bg-slate-700/50 border border-slate-600 text-yellow-300 font-bold text-right px-3 py-2 focus:border-yellow-500 focus:ring-2 focus:ring-yellow-500/20"
                            >
                            <span class="text-slate-400">%</span>
                        </div>
                    </div>
                </div>

                <button 
                    type="submit" 
                    class="w-full px-6 py-3 rounded-lg bg-gradient-to-r from-yellow-600 to-yellow-700 hover:from-yellow-700 hover:to-yellow-800 text-white font-semibold transition-all flex items-center justify-center gap-2"
                    id="simulateBtn"
                >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                    Lancer Simulation
                </button>
            </form>

            <!-- Infos rapides -->
            <div class="mt-8 pt-6 border-t border-slate-700 space-y-3">
                <div class="bg-slate-700/50 rounded-lg p-4 border border-slate-600">
                    <p class="text-slate-400 text-xs uppercase tracking-wider mb-2">Articles Total</p>
                    <p class="text-yellow-300 font-bold text-2xl">{{ $articles->count() }}</p>
                </div>
            </div>
        </div>

        <!-- Résultats -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Message initial -->
            <div id="initialMessage" class="bg-gradient-to-br from-slate-800 to-slate-900 rounded-xl p-12 border border-slate-700 text-center">
                <svg class="w-16 h-16 text-slate-700 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                <p class="text-slate-500">Ajustez les paramètres et lancez la simulation</p>
            </div>

            <!-- Loading -->
            <div id="loadingContainer" class="hidden bg-gradient-to-br from-slate-800 to-slate-900 rounded-xl p-12 border border-slate-700 text-center">
                <div class="w-12 h-12 rounded-full border-4 border-slate-700 border-t-yellow-500 animate-spin mx-auto mb-4"></div>
                <p class="text-slate-400">Calcul en cours...</p>
            </div>

            <!-- Résultats -->
            <div id="resultsContainer" class="hidden space-y-4">
                <h3 class="font-bold text-xl text-white">Résultats</h3>
                
                <div class="grid grid-cols-2 gap-3">
                    <div class="bg-gradient-to-br from-slate-800 to-slate-900 rounded-lg p-4 border border-slate-700">
                        <p class="text-slate-400 text-xs uppercase tracking-wider mb-2">Stock Actuel</p>
                        <p class="text-white font-bold text-lg" id="currentQuantity">-</p>
                    </div>
                    <div class="bg-gradient-to-br from-slate-800 to-slate-900 rounded-lg p-4 border border-yellow-500/30">
                        <p class="text-slate-400 text-xs uppercase tracking-wider mb-2">Stock Simulé</p>
                        <p class="text-yellow-300 font-bold text-lg" id="simulatedQuantity">-</p>
                    </div>
                    <div class="bg-gradient-to-br from-slate-800 to-slate-900 rounded-lg p-4 border border-slate-700">
                        <p class="text-slate-400 text-xs uppercase tracking-wider mb-2">Articles Critiques</p>
                        <p class="text-white font-bold text-lg" id="currentCritical">-</p>
                    </div>
                    <div class="bg-gradient-to-br from-slate-800 to-slate-900 rounded-lg p-4 border border-slate-700" id="simulatedCriticalCard">
                        <p class="text-slate-400 text-xs uppercase tracking-wider mb-2">Critiques (sim.)</p>
                        <p id="simulatedCritical" class="font-bold text-lg text-white">-</p>
                    </div>
                </div>

                <div class="bg-gradient-to-br from-slate-800 to-slate-900 rounded-lg p-4 border border-slate-700">
                    <h4 class="text-white/90 font-semibold mb-3">Impact Estimé</h4>
                    <div class="space-y-2 text-sm">
                        <div class="flex justify-between items-center">
                            <span class="text-slate-400">Augmentation de quantité:</span>
                            <span id="quantityChange" class="text-yellow-300 font-bold">-</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-slate-400">Mouvements supplémentaires:</span>
                            <span id="movementsChange" class="text-yellow-300 font-bold">-</span>
                        </div>
                        <div id="criticalWarning" class="mt-3 pt-3 border-t border-slate-700 hidden">
                            <p class="text-red-300 font-semibold text-xs mb-2">⚠️ Articles devenant critiques:</p>
                            <ul id="criticalList" class="space-y-1 text-xs text-slate-300"></ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Tableau détaillé -->
    <div id="detailedResultsContainer" class="hidden">
        <div class="bg-gradient-to-br from-slate-800 to-slate-900 rounded-xl border border-slate-700 overflow-hidden">
            <div class="p-6 border-b border-slate-700 bg-slate-800/50">
                <h3 class="font-bold text-xl text-white">Détail par Article</h3>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full divide-y divide-slate-700">
                    <thead class="bg-slate-800/50">
                        <tr>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-slate-300 uppercase tracking-wider">Article</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-slate-300 uppercase tracking-wider">Stock Actuel</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-slate-300 uppercase tracking-wider">Stock Simulé</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-slate-300 uppercase tracking-wider">Changement</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-slate-300 uppercase tracking-wider">Mouvements</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-700" id="detailedTableBody">
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
    const percentageSlider = document.getElementById('percentageSlider');
    const percentageInput = document.getElementById('percentageInput');
    const simulationForm = document.getElementById('simulationForm');
    const resultsContainer = document.getElementById('resultsContainer');
    const initialMessage = document.getElementById('initialMessage');
    const loadingContainer = document.getElementById('loadingContainer');
    const detailedResultsContainer = document.getElementById('detailedResultsContainer');
    const detailedTableBody = document.getElementById('detailedTableBody');

    // Synchroniser slide et input
    percentageSlider.addEventListener('input', (e) => {
        percentageInput.value = e.target.value;
    });

    percentageInput.addEventListener('input', (e) => {
        percentageSlider.value = e.target.value;
    });

    // Soumettre le formulaire
    simulationForm.addEventListener('submit', async (e) => {
        e.preventDefault();

        const percentage = percentageInput.value;
        
        resultsContainer.classList.add('hidden');
        initialMessage.classList.add('hidden');
        loadingContainer.classList.remove('hidden');
        detailedResultsContainer.classList.add('hidden');

        try {
            const response = await fetch('{{ route("simulations.simulate") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value
                },
                body: JSON.stringify({
                    increase_percentage: percentage
                })
            });

            const data = await response.json();

            if (data.success) {
                displayResults(data);
                displayDetailedResults(data);
                loadingContainer.classList.add('hidden');
                resultsContainer.classList.remove('hidden');
                detailedResultsContainer.classList.remove('hidden');
            }
        } catch (error) {
            console.error('Erreur:', error);
            alert('Erreur lors de la simulation.');
            loadingContainer.classList.add('hidden');
            initialMessage.classList.remove('hidden');
        }
    });

    function displayResults(data) {
        document.getElementById('currentQuantity').textContent = data.current.total_quantity.toLocaleString('fr-FR');
        document.getElementById('simulatedQuantity').textContent = data.simulated.total_quantity.toLocaleString('fr-FR');
        document.getElementById('currentCritical').textContent = data.current.articles_with_critical_stock;
        
        const simulatedCriticalEl = document.getElementById('simulatedCritical');
        const criticalCard = document.getElementById('simulatedCriticalCard');
        const criticalChange = data.simulated.articles_with_critical_stock - data.current.articles_with_critical_stock;
        simulatedCriticalEl.textContent = data.simulated.articles_with_critical_stock;
        
        if (criticalChange > 0) {
            simulatedCriticalEl.classList.remove('text-white');
            simulatedCriticalEl.classList.add('text-red-400');
            criticalCard.classList.remove('border-slate-700');
            criticalCard.classList.add('border-red-500/30');
        } else {
            simulatedCriticalEl.classList.remove('text-red-400');
            simulatedCriticalEl.classList.add('text-white');
            criticalCard.classList.remove('border-red-500/30');
            criticalCard.classList.add('border-slate-700');
        }

        document.getElementById('quantityChange').textContent = 
            (data.impact.quantity_change > 0 ? '+' : '') + data.impact.quantity_change.toLocaleString('fr-FR') + 
            ' (' + (data.impact.quantity_change_percent > 0 ? '+' : '') + data.impact.quantity_change_percent + '%)';

        document.getElementById('movementsChange').textContent = 
            (data.impact.movements_change > 0 ? '+' : '') + data.impact.movements_change;

        const criticalWarning = document.getElementById('criticalWarning');
        const criticalList = document.getElementById('criticalList');
        
        if (data.impact.articles_becoming_critical.length > 0) {
            criticalWarning.classList.remove('hidden');
            criticalList.innerHTML = '';
            data.impact.articles_becoming_critical.forEach(article => {
                const li = document.createElement('li');
                li.innerHTML = `<strong>${article.item_code}</strong> - ${article.designation}<br/>` +
                    `Stock: ${article.current_stock} → ${article.simulated_stock}`;
                criticalList.appendChild(li);
            });
        } else {
            criticalWarning.classList.add('hidden');
        }
    }

    function displayDetailedResults(data) {
        detailedTableBody.innerHTML = '';

        Object.entries(data.simulated.by_article).forEach(([id, article]) => {
            const current = data.current.by_article[id];
            const stockChange = article.current_stock - current.current_stock;
            
            const row = document.createElement('tr');
            row.className = 'hover:bg-slate-800/50 transition-colors';
            row.innerHTML = `
                <td class="px-6 py-4">
                    <div>
                        <div class="text-white/90 font-semibold text-sm">${article.item_code}</div>
                        <div class="text-slate-400 text-xs">${article.designation}</div>
                    </div>
                </td>
                <td class="px-6 py-4 text-slate-300">${current.current_stock}</td>
                <td class="px-6 py-4 text-slate-300">${article.current_stock}</td>
                <td class="px-6 py-4">
                    <span class="${stockChange < 0 ? 'text-red-400' : 'text-green-400'} font-semibold">
                        ${stockChange > 0 ? '+' : ''}${stockChange}
                    </span>
                </td>
                <td class="px-6 py-4 text-slate-300">
                    ${current.movements_count} → ${article.movements_count}
                </td>
            `;
            detailedTableBody.appendChild(row);
        });
    }
</script>
@endsection
