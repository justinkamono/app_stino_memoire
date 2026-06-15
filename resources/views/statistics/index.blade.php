@extends('layouts.app')

@section('page_title', 'Statistiques')
@section('page_description', 'Tableau de bord des statistiques et analyses')

@section('content')
<div class="space-y-6 animate-slideUp">
    <!-- HEADER -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-bold text-slate-900">Statistiques</h1>
            <p class="text-slate-600 mt-2">Aperçu global de votre activité (60 derniers jours)</p>
        </div>
    </div>

    <!-- KPI CARDS -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4">
        <!-- Total Mouvements -->
        <div class="card overflow-hidden bg-white hover:shadow-lg transition-all duration-300">
            <div class="p-6 border-b border-slate-200 bg-gradient-to-r from-blue-50 to-transparent">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-slate-600">Mouvements</p>
                        <p class="text-3xl font-bold text-slate-900 mt-2">{{ $totalMovements }}</p>
                    </div>
                    <div class="w-12 h-12 rounded-lg bg-blue-100 flex items-center justify-center">
                        <svg class="w-6 h-6 text-blue-600" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M2 11a1 1 0 011-1h2a1 1 0 011 1v5a1 1 0 01-1 1H3a1 1 0 01-1-1v-5zM8 7a1 1 0 011-1h2a1 1 0 011 1v9a1 1 0 01-1 1H9a1 1 0 01-1-1V7zM14 4a1 1 0 011-1h2a1 1 0 011 1v12a1 1 0 01-1 1h-2a1 1 0 01-1-1V4z"/>
                        </svg>
                    </div>
                </div>
            </div>
            <div class="px-6 py-3 bg-slate-50">
                <p class="text-xs text-slate-500 font-medium">Enregistrés ce mois</p>
            </div>
        </div>

        <!-- Entrées -->
        <div class="card overflow-hidden bg-white hover:shadow-lg transition-all duration-300">
            <div class="p-6 border-b border-slate-200 bg-gradient-to-r from-emerald-50 to-transparent">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-slate-600">Entrées</p>
                        <p class="text-3xl font-bold text-emerald-600 mt-2">+{{ $totalEntrees }}</p>
                    </div>
                    <div class="w-12 h-12 rounded-lg bg-emerald-100 flex items-center justify-center">
                        <svg class="w-6 h-6 text-emerald-600" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M12 7a1 1 0 110-2h5a1 1 0 011 1v5a1 1 0 11-2 0V9.414l-4.293 4.293a1 1 0 01-1.414-1.414L13.586 8H12z" clip-rule="evenodd"/>
                        </svg>
                    </div>
                </div>
            </div>
            <div class="px-6 py-3 bg-slate-50">
                <p class="text-xs text-slate-500 font-medium">Total (+)</p>
            </div>
        </div>

        <!-- Sorties -->
        <div class="card overflow-hidden bg-white hover:shadow-lg transition-all duration-300">
            <div class="p-6 border-b border-slate-200 bg-gradient-to-r from-red-50 to-transparent">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-slate-600">Sorties</p>
                        <p class="text-3xl font-bold text-red-600 mt-2">-{{ $totalSorties }}</p>
                    </div>
                    <div class="w-12 h-12 rounded-lg bg-red-100 flex items-center justify-center">
                        <svg class="w-6 h-6 text-red-600" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M3 10a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1z" clip-rule="evenodd"/>
                        </svg>
                    </div>
                </div>
            </div>
            <div class="px-6 py-3 bg-slate-50">
                <p class="text-xs text-slate-500 font-medium">Total (-)</p>
            </div>
        </div>

        <!-- Articles -->
        <div class="card overflow-hidden bg-white hover:shadow-lg transition-all duration-300">
            <div class="p-6 border-b border-slate-200 bg-gradient-to-r from-purple-50 to-transparent">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-slate-600">Articles</p>
                        <p class="text-3xl font-bold text-purple-600 mt-2">{{ $articles }}</p>
                    </div>
                    <div class="w-12 h-12 rounded-lg bg-purple-100 flex items-center justify-center">
                        <svg class="w-6 h-6 text-purple-600" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M3 1a1 1 0 000 2h1.22l.305 1.222a.997.997 0 00.01.042l1.358 5.43-.893.892C3.74 11.846 4.632 14 6.414 14H15a1 1 0 000-2H6.414l1-1H14a1 1 0 00.894-.553l3-6A1 1 0 0017 6H6.28l-.31-1.243A1 1 0 005 4H3z"/>
                            <path d="M16 16a2 2 0 11-4 0 2 2 0 014 0zM4 12a2 2 0 11-4 0 2 2 0 014 0z"/>
                        </svg>
                    </div>
                </div>
            </div>
            <div class="px-6 py-3 bg-slate-50">
                <p class="text-xs text-slate-500 font-medium">En base de données</p>
            </div>
        </div>

        <!-- Prédictions -->
        <div class="card overflow-hidden bg-white hover:shadow-lg transition-all duration-300">
            <div class="p-6 border-b border-slate-200 bg-gradient-to-r from-orange-50 to-transparent">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-slate-600">Prédictions</p>
                        <p class="text-3xl font-bold text-orange-600 mt-2">{{ $predictions }}</p>
                    </div>
                    <div class="w-12 h-12 rounded-lg bg-orange-100 flex items-center justify-center">
                        <svg class="w-6 h-6 text-orange-600" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                        </svg>
                    </div>
                </div>
            </div>
            <div class="px-6 py-3 bg-slate-50">
                <p class="text-xs text-slate-500 font-medium">Générées</p>
            </div>
        </div>
    </div>

    <!-- CHART: HISTORIQUE DES MOUVEMENTS (60 JOURS) -->
    <div class="card overflow-hidden bg-white">
        <div class="px-8 py-6 border-b border-slate-200 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-lg bg-orange-100 flex items-center justify-center">
                    <svg class="w-6 h-6 text-orange-600" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M2 11a1 1 0 011-1h2a1 1 0 011 1v5a1 1 0 01-1 1H3a1 1 0 01-1-1v-5zM8 7a1 1 0 011-1h2a1 1 0 011 1v9a1 1 0 01-1 1H9a1 1 0 01-1-1V7zM14 4a1 1 0 011-1h2a1 1 0 011 1v12a1 1 0 01-1 1h-2a1 1 0 01-1-1V4z"/>
                    </svg>
                </div>
                <div>
                    <h2 class="text-xl font-bold text-slate-900">Historique des Mouvements</h2>
                    <p class="text-sm text-slate-600">60 derniers jours</p>
                </div>
            </div>
        </div>
        
        <div class="p-8">
            <canvas id="movementsChart" style="max-height: 300px;"></canvas>
        </div>
    </div>

    <!-- ACTION BUTTONS -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <a href="{{ route('movements.index') }}" class="card overflow-hidden bg-white hover:shadow-lg transition-all duration-300 group cursor-pointer">
            <div class="p-6 flex items-center gap-4 group-hover:bg-blue-50 transition-colors">
                <div class="w-12 h-12 rounded-lg bg-blue-100 flex items-center justify-center group-hover:scale-110 transition-transform">
                    <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4"/>
                    </svg>
                </div>
                <div>
                    <p class="font-bold text-slate-900">Voir les Mouvements</p>
                    <p class="text-sm text-slate-600">Détail complet des mouvements</p>
                </div>
            </div>
        </a>

        <a href="{{ route('predictions.index') }}" class="card overflow-hidden bg-white hover:shadow-lg transition-all duration-300 group cursor-pointer">
            <div class="p-6 flex items-center gap-4 group-hover:bg-orange-50 transition-colors">
                <div class="w-12 h-12 rounded-lg bg-orange-100 flex items-center justify-center group-hover:scale-110 transition-transform">
                    <svg class="w-6 h-6 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9 5a4 4 0 100-8 4 4 0 000 8z"/>
                    </svg>
                </div>
                <div>
                    <p class="font-bold text-slate-900">Voir les Prédictions</p>
                    <p class="text-sm text-slate-600">Prédictions IA générées</p>
                </div>
            </div>
        </a>

        <a href="{{ route('articles.index') }}" class="card overflow-hidden bg-white hover:shadow-lg transition-all duration-300 group cursor-pointer">
            <div class="p-6 flex items-center gap-4 group-hover:bg-purple-50 transition-colors">
                <div class="w-12 h-12 rounded-lg bg-purple-100 flex items-center justify-center group-hover:scale-110 transition-transform">
                    <svg class="w-6 h-6 text-purple-600" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M3 1a1 1 0 000 2h1.22l.305 1.222a.997.997 0 00.01.042l1.358 5.43-.893.892C3.74 11.846 4.632 14 6.414 14H15a1 1 0 000-2H6.414l1-1H14a1 1 0 00.894-.553l3-6A1 1 0 0017 6H6.28l-.31-1.243A1 1 0 005 4H3z"/>
                        <path d="M16 16a2 2 0 11-4 0 2 2 0 014 0zM4 12a2 2 0 11-4 0 2 2 0 014 0z"/>
                    </svg>
                </div>
                <div>
                    <p class="font-bold text-slate-900">Gérer les Articles</p>
                    <p class="text-sm text-slate-600">Liste complète des articles</p>
                </div>
            </div>
        </a>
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
