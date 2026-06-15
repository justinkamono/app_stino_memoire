@extends('layouts.app')

@section('page_title', 'Sélection du Magasin')
@section('page_description', 'Choisissez un magasin pour voir ses prédictions IA')

@section('content')
<div class="space-y-6 animate-slideUp">
    <!-- HEADER ACTION -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-bold text-slate-900">Magasins Disponibles</h1>
            <p class="text-slate-600 mt-2">Sélectionnez un magasin pour analyser ses prédictions.</p>
        </div>
    </div>

    <!-- WAREHOUSES GRID -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($warehouses as $warehouse)
        <a href="{{ route('predictions.index', ['warehouse' => $warehouse]) }}" class="card p-6 overflow-hidden group hover:shadow-xl hover:scale-105 transition-all duration-300 border-l-4 border-violet-500 block">
            <div class="flex items-center gap-4">
                <div class="w-14 h-14 rounded-2xl bg-violet-100 flex items-center justify-center text-violet-600 group-hover:bg-violet-600 group-hover:text-white transition-colors duration-300">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                    </svg>
                </div>
                <div>
                    <h3 class="text-xl font-bold text-slate-900 group-hover:text-violet-700 transition-colors">{{ $warehouse }}</h3>
                    <p class="text-sm text-slate-500 mt-1">Cliquez pour voir les prédictions</p>
                </div>
            </div>
        </a>
        @empty
        <div class="col-span-full card p-10 text-center">
            <div class="w-16 h-16 mx-auto rounded-2xl bg-slate-100 flex items-center justify-center mb-4">
                <svg class="w-8 h-8 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/>
                </svg>
            </div>
            <h3 class="text-lg font-bold text-slate-900">Aucun magasin trouvé</h3>
            <p class="text-slate-500 mt-2">Assurez-vous qu'il y a des articles en stock assignés à des magasins.</p>
        </div>
        @endforelse
    </div>
</div>
@endsection
