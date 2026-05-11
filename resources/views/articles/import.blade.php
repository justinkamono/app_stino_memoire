@extends('layouts.app')

@section('page_title', 'Importer les données')
@section('page_description', 'Importer des articles depuis un fichier CSV/Excel')

@section('content')
<div class="space-y-6 animate-slideUp">
    <!-- HEADER -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-bold text-slate-900">Importer les Articles</h1>
            <p class="text-slate-600 mt-2">Chargez vos données d'inventaire depuis un fichier CSV ou Excel</p>
        </div>
        <a href="{{ route('articles.index') }}" class="btn-secondary">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            Retour
        </a>
    </div>

    <!-- IMPORT CARD -->
    <div class="card overflow-hidden">
        <div class="px-8 py-6 border-b border-slate-200 bg-gradient-to-r from-blue-50 to-transparent">
            <p class="text-sm font-bold text-slate-900 uppercase tracking-widest">
                📁 Sélectionnez un fichier
            </p>
        </div>

        <div class="p-8 space-y-6">
            <!-- Instructions -->
            <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 space-y-2">
                <p class="text-sm font-semibold text-blue-900">📋 Format attendu :</p>
                <ul class="text-sm text-blue-800 space-y-1 ml-4">
                    <li>✓ Fichiers acceptés: CSV, XLSX, XLS</li>
                    <li>✓ Taille maximale: 10 MB</li>
                    <li>✓ <strong>En-têtes requises</strong> (même casse) :
                        <code class="bg-white px-2 py-1 rounded text-xs border border-blue-300">Date, Store ID, Product ID, Category, Inventory Level, Units Sold, Units Ordered, Price, Demand Forecast</code>
                    </li>
                    <li>✓ Catégories supportées: Groceries, Electronics, Furniture, Clothing, Toys</li>
                    <li>✓ Chaque ligne crée un mouvement (vente/commande)</li>
                    <li>✓ Les articles avec 5+ mouvements peuvent avoir des analyses IA</li>
                </ul>
            </div>

            <!-- Upload Form -->
            <form action="{{ route('articles.import.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf

                <div class="space-y-3">
                    <label for="file" class="block text-sm font-semibold text-slate-900">Sélectionner un fichier</label>
                    <div class="relative">
                        <input 
                            type="file" 
                            name="file" 
                            id="file"
                            accept=".csv,.xlsx,.xls"
                            required
                            class="hidden"
                            onchange="updateFileName(this)"
                        />
                        <label 
                            for="file"
                            class="flex flex-col items-center justify-center w-full h-32 border-2 border-dashed border-slate-300 rounded-lg cursor-pointer hover:border-blue-500 hover:bg-blue-50 transition-all duration-300"
                        >
                            <div class="flex flex-col items-center justify-center pt-5 pb-6">
                                <svg class="w-10 h-10 text-slate-400 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                </svg>
                                <p class="text-sm text-slate-600">
                                    <span class="font-semibold">Cliquez pour charger</span> ou glissez-déposez
                                </p>
                                <p class="text-xs text-slate-500 mt-1">CSV, XLSX ou XLS (max. 10 MB)</p>
                            </div>
                        </label>
                    </div>
                    <p id="fileName" class="text-sm text-slate-600 font-medium hidden">
                        Fichier sélectionné: <span id="selectedName" class="text-blue-600"></span>
                    </p>
                    @error('file')
                        <p class="text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Sample File Download -->
                <div class="bg-slate-50 border border-slate-200 rounded-lg p-4">
                    <p class="text-sm text-slate-700 mb-3">
                        <strong>Besoin d'un exemple ?</strong> Utilisez le fichier retail_store_inventory.csv fourni ou téléchargez-le depuis :
                    </p>
                    <div class="text-xs text-slate-600 space-y-1 ml-4">
                        <p>📍 <code class="bg-white px-2 py-1 rounded border border-slate-200">c:\Users\Stino\Downloads\retail_store_inventory.csv</code></p>
                    </div>
                </div>

            <!-- Submit Button -->
            <div class="flex gap-3 pt-4">
                <button 
                    type="submit"
                    class="flex-1 px-6 py-3 rounded-lg bg-blue-600 text-white hover:bg-blue-700 transition-colors font-semibold shadow-lg"
                >
                    <svg class="w-5 h-5 inline-block mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M9 19l3 3m0 0l3-3m-3 3V10"/>
                    </svg>
                    Importer les données
                </button>
                <a 
                    href="{{ route('articles.index') }}"
                    class="px-6 py-3 rounded-lg bg-slate-200 text-slate-700 hover:bg-slate-300 transition-colors font-semibold"
                >
                    Annuler
                </a>
            </div>

            <!-- Sample Import Info -->
            <div class="bg-green-50 border border-green-200 rounded-lg p-4 space-y-3">
                <p class="text-sm font-semibold text-green-900">💡 Test d'abord ?</p>
                <p class="text-sm text-green-800">Si votre fichier est très volumineux (10k+ lignes), testez d'abord avec un sample pour vérifier que les données s'importent correctement.</p>
                <form method="POST" action="{{ route('articles.import.sample') }}" enctype="multipart/form-data" class="space-y-2" id="sampleForm">
                    @csrf
                    <input type="hidden" name="file" id="sampleFileInput" />
                    <button 
                        type="button"
                        onclick="copySampleFile()"
                        class="px-4 py-2 rounded-lg bg-green-600 text-white hover:bg-green-700 transition-colors font-semibold text-sm"
                    >
                        📊 Importer 100 lignes (Sample)
                    </button>
                </form>
            </div>

            <!-- Info Box -->
            <div class="bg-amber-50 border border-amber-200 rounded-lg p-4 space-y-2">
                <p class="text-sm font-semibold text-amber-900">⚠️ Important :</p>
                <ul class="text-sm text-amber-800 space-y-1 ml-4">
                    <li>• Les articles en doublon (même code) seront ignorés</li>
                    <li>• Les mouvements de stock seront automatiquement créés</li>
                    <li>• Les catégories seront mappées selon: Groceries/Electronics → A, Furniture/Clothing → B, Toys → C</li>
                    <li>• Un minimum de 5 mouvements est requis pour lancer l'analyse IA</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<script>
function updateFileName(input) {
    const fileNameSpan = document.getElementById('selectedName');
    const fileNameDiv = document.getElementById('fileName');
    
    if (input.files && input.files[0]) {
        fileNameSpan.textContent = input.files[0].name;
        fileNameDiv.classList.remove('hidden');
    } else {
        fileNameDiv.classList.add('hidden');
    }
}

function copySampleFile() {
    const fileInput = document.getElementById('file');
    const sampleFileInput = document.getElementById('sampleFileInput');
    
    if (!fileInput.files || fileInput.files.length === 0) {
        alert('Veuillez d\'abord sélectionner un fichier');
        return;
    }
    
    const dataTransfer = new DataTransfer();
    dataTransfer.items.add(fileInput.files[0]);
    sampleFileInput.files = dataTransfer.files;
    
    // Soumet le formulaire
    document.getElementById('sampleForm').submit();
}
</script>
@endsection
