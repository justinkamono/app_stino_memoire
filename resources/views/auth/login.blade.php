@extends('layouts.guest')

@section('content')
    <!-- Logo Section -->
    <div class="text-center mb-8">
        <div class="flex items-center justify-center gap-3 mb-6">
            <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-orange-500 to-orange-600 flex items-center justify-center shadow-lg">
                <svg class="w-7 h-7 text-white" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M12 2L2 7v10c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V7l-10-5z"/>
                </svg>
            </div>
            <div>
                <h1 class="text-3xl font-bold text-slate-900">Optimine</h1>
                <p class="text-xs text-slate-600 font-semibold">Smart Inventory</p>
            </div>
        </div>
        <h2 class="text-2xl font-bold text-slate-900 mb-2">Bienvenue</h2>
        <p class="text-slate-700 font-medium">Connectez-vous à votre compte Optimine 243</p>
    </div>

    <!-- Login Card -->
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-8 backdrop-blur-sm">
        
        <!-- Error Messages -->
        @if ($errors->any())
            <div class="mb-6 p-4 rounded-xl bg-red-50 border border-red-200">
                <div class="flex items-start gap-3">
                    <svg class="w-5 h-5 text-red-600 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                    </svg>
                    <div>
                        <p class="font-semibold text-red-900">Erreur d'authentification</p>
                        @foreach ($errors->all() as $error)
                            <p class="text-sm text-red-800 mt-1">{{ $error }}</p>
                        @endforeach
                    </div>
                </div>
            </div>
        @endif

        <!-- Login Form -->
        <form method="POST" action="{{ route('login') }}" class="space-y-6">
            @csrf

            <!-- Email Field -->
            <div>
                <label for="email" class="block text-sm font-bold text-slate-900 mb-2">
                    Adresse Email
                </label>
                <div class="relative">
                    <input 
                        id="email" 
                        type="email" 
                        name="email" 
                        value="{{ old('email') }}" 
                        required 
                        autofocus
                        class="w-full px-4 py-3 rounded-xl border-2 border-slate-200 bg-slate-50 text-slate-900 placeholder-slate-500 focus:outline-none focus:border-orange-500 focus:ring-2 focus:ring-orange-200 transition-all font-medium"
                        placeholder="vous@exemple.com"
                    >
                    <svg class="absolute right-3 top-3.5 w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                    </svg>
                </div>
                @error('email')
                    <p class="mt-1 text-sm font-semibold text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Password Field -->
            <div>
                <label for="password" class="block text-sm font-bold text-slate-900 mb-2">
                    Mot de passe
                </label>
                <div class="relative">
                    <input 
                        id="password" 
                        type="password" 
                        name="password" 
                        required
                        class="w-full px-4 py-3 rounded-xl border-2 border-slate-200 bg-slate-50 text-slate-900 placeholder-slate-500 focus:outline-none focus:border-orange-500 focus:ring-2 focus:ring-orange-200 transition-all font-medium"
                        placeholder="••••••••"
                    >
                    <svg class="absolute right-3 top-3.5 w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                    </svg>
                </div>
                @error('password')
                    <p class="mt-1 text-sm font-semibold text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Remember Me -->
            <div class="flex items-center">
                <input 
                    id="remember" 
                    type="checkbox" 
                    name="remember"
                    class="w-4 h-4 rounded border-slate-300 text-orange-600 focus:ring-orange-500 focus:ring-2"
                >
                <label for="remember" class="ml-3 text-sm font-medium text-slate-900">
                    Se souvenir de moi
                </label>
            </div>

            <!-- Submit Button -->
            <button 
                type="submit"
                class="w-full px-4 py-3 rounded-xl font-bold text-white bg-gradient-to-r from-orange-500 to-orange-600 hover:from-orange-600 hover:to-orange-700 focus:outline-none focus:ring-2 focus:ring-orange-500 focus:ring-offset-2 transition-all shadow-sm"
            >
                Se Connecter
            </button>
        </form>

        <!-- Links -->
        <div class="mt-6 space-y-3 text-center">
            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}" class="inline-block text-sm text-orange-600 hover:text-orange-700 font-bold transition-colors">
                    Mot de passe oublié?
                </a>
            @endif

            @if (Route::has('register'))
                <div class="border-t border-slate-200 pt-4">
                    <p class="text-slate-900 text-sm font-medium">
                        Pas encore de compte?
                        <a href="{{ route('register') }}" class="text-orange-600 hover:text-orange-700 font-bold transition-colors">
                            S'enregistrer
                        </a>
                    </p>
                </div>
            @endif
        </div>
    </div>

    <!-- Info Box -->
    <div class="mt-8 p-4 rounded-xl bg-slate-100 border border-slate-200">
        <p class="text-sm text-slate-900 text-center font-semibold">
            <strong>Démonstration?</strong> Utilisez vos identifiants JD Edwards
        </p>
    </div>
@endsection
