<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Optimine 243') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

        <!-- Vite Scripts & Styles -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased bg-gradient-to-br from-slate-50 via-slate-100 to-slate-50 text-slate-900">
        <div class="flex h-screen bg-gradient-to-br from-slate-50 via-slate-100 to-slate-50">
            <!-- SIDEBAR -->
            <aside class="w-72 bg-white border-r border-slate-200 shadow-sm fixed h-screen flex flex-col overflow-y-auto">
                <!-- Logo & Branding -->
                <div class="p-6 border-b border-slate-200 bg-gradient-to-r from-orange-50 to-transparent">
                    <div class="flex items-center gap-3 mb-2">
                        <div class="w-11 h-11 rounded-2xl bg-gradient-to-br from-orange-500 via-orange-600 to-red-600 flex items-center justify-center shadow-lg shadow-orange-500/30">
                            <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 2L2 7v10c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V7l-10-5z"/>
                            </svg>
                        </div>
                        <div>
                            <h1 class="text-lg font-bold text-slate-900">Optimine 243</h1>
                            <p class="text-xs text-slate-500 font-medium">Smart Inventory</p>
                        </div>
                    </div>
                </div>

                <!-- Navigation Menu -->
                <nav class="flex-1 px-4 py-6 space-y-1">
                    <a href="{{ route('dashboard') }}" class="group flex items-center gap-3 px-4 py-3 rounded-xl font-medium transition-all duration-300 {{ request()->routeIs('dashboard') ? 'bg-gradient-to-r from-orange-50 to-transparent text-orange-600 border-l-4 border-orange-600' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                        <svg class="w-5 h-5 transition-transform {{ request()->routeIs('dashboard') ? 'scale-110' : '' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-3m0 0l7-4 7 4M5 9v10a1 1 0 001 1h12a1 1 0 001-1V9m-9 11l4-4m0 0l4 4m-4-4v4"/>
                        </svg>
                        <span>Tableau de bord</span>
                    </a>

                    <a href="{{ route('stocks.index') }}" class="group flex items-center gap-3 px-4 py-3 rounded-xl font-medium transition-all duration-300 {{ request()->routeIs('stocks.*') ? 'bg-gradient-to-r from-orange-50 to-transparent text-orange-600 border-l-4 border-orange-600' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                        <svg class="w-5 h-5 transition-transform {{ request()->routeIs('stocks.*') ? 'scale-110' : '' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4"/>
                        </svg>
                        <span>Catalogue JDE</span>
                    </a>

                    <a href="{{ route('alertes.index') }}" class="group flex items-center gap-3 px-4 py-3 rounded-xl font-medium transition-all duration-300 {{ request()->routeIs('alertes.*') ? 'bg-gradient-to-r from-orange-50 to-transparent text-orange-600 border-l-4 border-orange-600' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                        <svg class="w-5 h-5 transition-transform {{ request()->routeIs('alertes.*') ? 'scale-110' : '' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span>Alertes Rupture</span>
                    </a>

                    <div class="my-4 border-t border-slate-200"></div>

                    <p class="px-4 py-2 text-xs font-semibold text-slate-500 uppercase tracking-widest">Intelligence Artificielle</p>

                    <a href="{{ route('predictions.index') }}" class="group flex items-center gap-3 px-4 py-3 rounded-xl font-medium transition-all duration-300 {{ request()->routeIs('predictions.*') ? 'bg-gradient-to-r from-orange-50 to-transparent text-orange-600 border-l-4 border-orange-600' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                        <svg class="w-5 h-5 transition-transform {{ request()->routeIs('predictions.*') ? 'scale-110' : '' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9 5a4 4 0 100-8 4 4 0 000 8z"/>
                        </svg>
                        <span>Historique IA</span>
                    </a>

                    <a href="{{ route('modeles-predictifs.index') }}" class="group flex items-center gap-3 px-4 py-3 rounded-xl font-medium transition-all duration-300 {{ request()->routeIs('modeles-predictifs.*') ? 'bg-gradient-to-r from-orange-50 to-transparent text-orange-600 border-l-4 border-orange-600' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                        <svg class="w-5 h-5 transition-transform {{ request()->routeIs('modeles-predictifs.*') ? 'scale-110' : '' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7 7h10M7 17h10" />
                        </svg>
                        <span>Modèles IA</span>
                    </a>

                    <div class="my-4 border-t border-slate-200"></div>

                    <p class="px-4 py-2 text-xs font-semibold text-slate-500 uppercase tracking-widest">Système</p>

                    {{--
                    <a href="{{ route('imports.index') }}" class="group flex items-center gap-3 px-4 py-3 rounded-xl font-medium transition-all duration-300 {{ request()->routeIs('imports.*') ? 'bg-gradient-to-r from-orange-50 to-transparent text-orange-600 border-l-4 border-orange-600' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                        <svg class="w-5 h-5 transition-transform {{ request()->routeIs('imports.*') ? 'scale-110' : '' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                        </svg>
                        <span>Historique Imports</span>
                    </a>
                    --}}

                    @if(auth()->check() && auth()->user()->isAdmin())
                    <a href="{{ route('users.index') }}" class="group flex items-center gap-3 px-4 py-3 rounded-xl font-medium transition-all duration-300 {{ request()->routeIs('users.*') ? 'bg-gradient-to-r from-orange-50 to-transparent text-orange-600 border-l-4 border-orange-600' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                        <svg class="w-5 h-5 transition-transform {{ request()->routeIs('users.*') ? 'scale-110' : '' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                        </svg>
                        <span>Gestion Utilisateurs</span>
                    </a>

                    <a href="{{ route('warehouses.index') }}" class="group flex items-center gap-3 px-4 py-3 rounded-xl font-medium transition-all duration-300 {{ request()->routeIs('warehouses.*') ? 'bg-gradient-to-r from-orange-50 to-transparent text-orange-600 border-l-4 border-orange-600' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                        <svg class="w-5 h-5 transition-transform {{ request()->routeIs('warehouses.*') ? 'scale-110' : '' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                        </svg>
                        <span>Gestion Magasins</span>
                    </a>
                    @endif

                    <a href="{{ route('profile.edit') }}" class="group flex items-center gap-3 px-4 py-3 rounded-xl font-medium text-slate-600 hover:bg-slate-50 hover:text-slate-900 transition-all duration-300">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                        <span>Paramètres</span>
                    </a>
                </nav>

                <!-- User Profile at Bottom -->
                <div class="border-t border-slate-200 p-4 space-y-3">
                    <div class="flex items-center gap-3 p-4 rounded-xl bg-gradient-to-r from-orange-50 to-slate-50 border border-slate-200 hover:border-orange-300 transition-all duration-300">
                        <div class="w-10 h-10 rounded-full bg-gradient-to-br from-orange-400 to-orange-600 flex items-center justify-center text-white font-bold text-sm shadow-lg shadow-orange-500/30">
                            {{ substr(Auth::user()->name ?? 'U', 0, 1) }}
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-semibold text-slate-900">{{ Auth::user()->name ?? 'Stino' }}</p>
                            <p class="text-xs text-slate-600 truncate">{{ Auth::user()->email ?? 'stino@optimine243.cd' }}</p>
                        </div>
                    </div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="w-full flex items-center justify-center gap-2 px-4 py-2.5 rounded-lg bg-slate-100 hover:bg-red-50 text-slate-700 hover:text-red-700 font-semibold transition-all duration-300 hover:shadow-md">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                            </svg>
                            Déconnexion
                        </button>
                    </form>
                </div>
            </aside>

            <!-- MAIN CONTENT -->
            <main class="flex-1 ml-72 overflow-y-auto">
                <!-- TOP HEADER -->
                <div class="bg-white border-b border-slate-200 sticky top-0 z-40 backdrop-blur-md bg-white/80">
                    <div class="flex items-center justify-between px-8 py-5">
                        <div class="flex-1">
                            <h2 class="text-2xl font-bold text-slate-900">@yield('page_title', 'Dashboard')</h2>
                            <p class="text-sm text-slate-600 mt-1">@yield('page_description', 'Bienvenue sur votre tableau de bord')</p>
                        </div>
                        
                        <div class="flex items-center gap-4">
                            @php
                                $iaStatus = app(\App\Services\PythonIAService::class)->checkServiceStatus();
                                $iaOnline = ($iaStatus['status'] ?? '') === 'online';
                            @endphp
                            <div class="flex items-center gap-2 px-4 py-2 rounded-full border {{ $iaOnline ? 'bg-emerald-50 border-emerald-200' : 'bg-red-50 border-red-200' }}">
                                @if($iaOnline)
                                    <span class="relative inline-flex h-2.5 w-2.5">
                                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                                        <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-emerald-600"></span>
                                    </span>
                                    <span class="text-sm font-semibold text-emerald-800">IA Optimine Active</span>
                                @else
                                    <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-red-600"></span>
                                    <span class="text-sm font-semibold text-red-800">IA Hors ligne</span>
                                @endif
                            </div>

                            @php
                                $navAlerts = \App\Models\Stock::where('stock_on_hand', '<=', 0)
                                    ->when(auth()->check() && auth()->user()->role === 'manager', function($q) {
                                        $q->where('warehouse', auth()->user()->warehouse);
                                    })
                                    ->take(4)
                                    ->get();
                                $unreadCount = $navAlerts->count();
                            @endphp

                            <!-- Notifications Dropdown -->
                            <div class="relative" x-data="{ open: false }">
                                <button @click="open = !open" @click.away="open = false" class="relative p-2.5 rounded-lg hover:bg-slate-100 transition-all duration-300 group">
                                    <svg class="w-6 h-6 text-slate-600 group-hover:text-slate-900" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                                    </svg>
                                    @if($unreadCount > 0)
                                    <span class="absolute top-1 right-1 h-2.5 w-2.5 bg-orange-500 rounded-full animate-pulse"></span>
                                    @endif
                                </button>

                                <!-- Dropdown Panel -->
                                <div x-show="open" 
                                     x-transition:enter="transition ease-out duration-200"
                                     x-transition:enter-start="opacity-0 scale-95"
                                     x-transition:enter-end="opacity-100 scale-100"
                                     x-transition:leave="transition ease-in duration-75"
                                     x-transition:leave-start="opacity-100 scale-100"
                                     x-transition:leave-end="opacity-0 scale-95"
                                     class="absolute right-0 mt-2 w-80 bg-white rounded-2xl shadow-xl border border-slate-100 overflow-hidden z-50"
                                     style="display: none;">
                                    
                                    <!-- Header -->
                                    <div class="p-4 border-b border-slate-100 bg-slate-50 flex justify-between items-center">
                                        <h3 class="text-sm font-bold text-slate-800">Notifications</h3>
                                        @if($unreadCount > 0)
                                        <span class="bg-orange-100 text-orange-600 text-xs font-bold px-2 py-1 rounded-full">{{ $unreadCount }} urgences</span>
                                        @endif
                                    </div>

                                    <!-- Body -->
                                    <div class="max-h-[320px] overflow-y-auto">
                                        @if($unreadCount > 0)
                                            @foreach($navAlerts as $alert)
                                            <a href="{{ route('stocks.show', $alert->id) }}" class="flex items-start gap-3 p-4 border-b border-slate-50 hover:bg-slate-50 transition-colors">
                                                <div class="w-8 h-8 rounded-full bg-red-100 flex items-center justify-center flex-shrink-0 mt-0.5">
                                                    <svg class="w-4 h-4 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                                                </div>
                                                <div>
                                                    <p class="text-sm font-semibold text-slate-800 line-clamp-1">{{ $alert->description ?? $alert->item_number }}</p>
                                                    <p class="text-xs text-slate-500 mt-0.5">Rupture de stock ({{ $alert->warehouse }}). ROP: {{ $alert->calculated_reorder_point ?? 'N/A' }}</p>
                                                    <p class="text-[10px] text-slate-400 mt-1">{{ $alert->updated_at ? $alert->updated_at->diffForHumans() : 'Récemment' }}</p>
                                                </div>
                                            </a>
                                            @endforeach
                                        @else
                                            <div class="p-6 text-center">
                                                <div class="w-12 h-12 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-3">
                                                    <svg class="w-6 h-6 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path></svg>
                                                </div>
                                                <p class="text-sm text-slate-500">Aucune alerte de rupture</p>
                                            </div>
                                        @endif
                                    </div>

                                    <!-- Footer -->
                                    <div class="p-3 border-t border-slate-100 bg-white text-center">
                                        <a href="{{ route('stocks.index') }}?filter=urgent" class="text-xs font-semibold text-orange-600 hover:text-orange-700 transition-colors">Voir toutes les alertes</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- PAGE CONTENT -->
                <div class="p-8">
                    @if(session('success') || session('error') || session('warning'))
                        <div class="space-y-4 mb-6">
                            @if(session('success'))
                                <div class="rounded-3xl border border-emerald-200 bg-emerald-50 p-4 text-emerald-900 shadow-sm">
                                    <p class="font-semibold">Succès</p>
                                    <p class="text-sm mt-1">{{ session('success') }}</p>
                                </div>
                            @endif

                            @if(session('error'))
                                <div class="rounded-3xl border border-red-200 bg-red-50 p-4 text-red-900 shadow-sm">
                                    <p class="font-semibold">Erreur</p>
                                    <p class="text-sm mt-1">{{ session('error') }}</p>
                                </div>
                            @endif

                            @if(session('warning'))
                                <div class="rounded-3xl border border-amber-200 bg-amber-50 p-4 text-amber-900 shadow-sm">
                                    <p class="font-semibold">Attention</p>
                                    <p class="text-sm mt-1">{{ session('warning') }}</p>
                                </div>
                            @endif
                        </div>
                    @endif

                    @yield('content')
                </div>
            </main>
        </div>

        <!-- Global Styles -->
        <style>
            ::-webkit-scrollbar {
                width: 8px;
                height: 8px;
            }
            ::-webkit-scrollbar-track {
                background: transparent;
            }
            ::-webkit-scrollbar-thumb {
                background: #cbd5e1;
                border-radius: 4px;
            }
            ::-webkit-scrollbar-thumb:hover {
                background: #94a3b8;
            }
        </style>

        @yield('scripts')
    </body>
</html>
