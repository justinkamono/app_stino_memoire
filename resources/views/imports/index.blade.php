<div class="card p-6 mb-8 border border-slate-200 shadow-sm">
    <h3 class="text-lg font-bold text-slate-900 mb-4">Nouvelle Analyse d'Inventaire</h3>
    <form id="importForm" action="{{ route('import.store') }}" method="POST" enctype="multipart/form-data" class="flex items-end gap-4">
        @csrf
        <div class="flex-1">
            <label class="block text-sm font-medium text-slate-700 mb-2">Fichier d'extraction JDE (CSV)</label>
            <input type="file" name="jde_file" id="jde_file" accept=".csv" required
                class="block w-full text-sm text-slate-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-semibold file:bg-orange-50 file:text-orange-700 hover:file:bg-orange-100 border border-slate-200 rounded-xl">
        </div>
        <button type="submit" id="btn-submit" class="btn-primary px-6 py-2.5 h-11">Lancer l'Analyse IA</button>
    </form>

    <div id="loadingBox" class="hidden mt-6 bg-slate-50 border border-slate-200 rounded-xl p-5">
        <h4 class="text-sm font-bold text-slate-900 mb-3 flex items-center gap-2">
            <svg class="w-5 h-5 text-orange-500 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
            Traitement en cours... Ne fermez pas cette page.
        </h4>
        <div class="space-y-3 font-mono text-xs text-slate-600 ml-7">
            <p id="step1" class="text-orange-600 font-bold">⏳ 1. Nettoyage des données JDE en cours...</p>
            <p id="step2" class="opacity-50">🤖 2. Inférence du modèle d'Intelligence Artificielle...</p>
            <p id="step3" class="opacity-50">💾 3. Mise à jour de la base de données et génération des alertes...</p>
        </div>
    </div>
</div>

<div class="card overflow-hidden">
    <div class="px-6 py-4 border-b border-slate-200 bg-slate-50">
        <h3 class="font-bold text-slate-900">Historique des Opérations IA</h3>
    </div>
    <table class="w-full text-sm text-left">
        <thead class="bg-slate-100 text-slate-600">
            <tr>
                <th class="py-3 px-6">Date de l'import</th>
                <th class="py-3 px-6">Fichier traité</th>
                <th class="py-3 px-6 text-center">Lignes analysées</th>
                <th class="py-3 px-6 text-center">Alertes générées</th>
                <th class="py-3 px-6">Statut de l'IA</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            <tr>
                <td class="py-3 px-6 font-medium text-slate-900">15 Mai 2026 à 14:30</td>
                <td class="py-3 px-6 text-slate-600">kamoa_export_may.csv</td>
                <td class="py-3 px-6 text-center font-semibold">5 407</td>
                <td class="py-3 px-6 text-center text-red-600 font-bold">12</td>
                <td class="py-3 px-6">
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-medium bg-emerald-100 text-emerald-800">
                        <span class="w-2 h-2 rounded-full bg-emerald-500"></span> Terminé
                    </span>
                </td>
            </tr>
        </tbody>
    </table>
</div>

<script>
document.getElementById('importForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    let form = this;
    let formData = new FormData(form);
    let submitBtn = document.getElementById('btn-submit');
    let loadingBox = document.getElementById('loadingBox');
    
    // UI: Bloquer le bouton et afficher la zone de chargement
    submitBtn.disabled = true;
    submitBtn.innerHTML = "Traitement...";
    submitBtn.classList.add('opacity-50', 'cursor-not-allowed');
    loadingBox.classList.remove('hidden');

    // Simulation visuelle des étapes pour rassurer l'utilisateur
    setTimeout(() => {
        document.getElementById('step1').classList.replace('text-orange-600', 'text-emerald-600');
        document.getElementById('step1').innerHTML = "1. Nettoyage des données JDE terminé.";
        
        document.getElementById('step2').classList.remove('opacity-50');
        document.getElementById('step2').classList.add('text-orange-600', 'font-bold');
    }, 1500);

    // Requête AJAX réelle vers Laravel
    fetch(form.action, {
        method: 'POST',
        body: formData,
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(response => response.json())
    .then(data => {
        if(data.success) {
            // UI: Étape finale
            document.getElementById('step2').classList.replace('text-orange-600', 'text-emerald-600');
            document.getElementById('step2').innerHTML = " 2. Inférence du modèle terminée.";
            
            document.getElementById('step3').classList.remove('opacity-50');
            document.getElementById('step3').classList.add('text-emerald-600', 'font-bold');
            document.getElementById('step3').innerHTML = " 3. Base de données à jour ! Rechargement...";
            
            // Recharger la page après 1 seconde pour voir les résultats
            setTimeout(() => window.location.reload(), 1000);
        } else {
            alert(data.message);
            window.location.reload();
        }
    })
    .catch(error => {
        alert("Une erreur s'est produite lors de l'importation.");
        window.location.reload();
    });
});
</script>