@extends('layouts.guest')

@section('content')
<div class="flex items-center justify-center min-h-screen bg-gradient-to-br from-slate-900 via-slate-950 to-slate-900 px-4">
    <div class="w-full max-w-md">
        <!-- CARD -->
        <div class="bg-gradient-to-br from-slate-800 to-slate-900 rounded-xl p-8 border border-slate-700 shadow-2xl">
            <!-- HEADER -->
            <div class="text-center mb-8">
                <h1 class="text-3xl font-bold text-white mb-2">Créer un compte</h1>
                <p class="text-slate-400">Rejoindre Kamoa Stock IA</p>
            </div>

            <form method="POST" action="{{ route('register') }}" class="space-y-4">
                @csrf

                <!-- NAME -->
                <div>
                    <label for="name" class="block text-sm font-semibold text-slate-200 mb-2">Nom</label>
                    <input 
                        id="name" 
                        type="text" 
                        name="name" 
                        value="{{ old('name') }}" 
                        required 
                        autofocus
                        class="w-full bg-slate-700/50 border border-slate-600 rounded-lg px-4 py-3 text-white placeholder-slate-400 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 transition-all"
                        placeholder="Votre nom"
                    >
                    @error('name') <p class="text-red-400 text-sm mt-1">{{ $message }}</p> @enderror
                </div>

                <!-- EMAIL -->
                <div>
                    <label for="email" class="block text-sm font-semibold text-slate-200 mb-2">Email</label>
                    <input 
                        id="email" 
                        type="email" 
                        name="email" 
                        value="{{ old('email') }}" 
                        required
                        class="w-full bg-slate-700/50 border border-slate-600 rounded-lg px-4 py-3 text-white placeholder-slate-400 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 transition-all"
                        placeholder="your@email.com"
                    >
                    @error('email') <p class="text-red-400 text-sm mt-1">{{ $message }}</p> @enderror
                </div>

                <!-- PASSWORD -->
                <div>
                    <label for="password" class="block text-sm font-semibold text-slate-200 mb-2">Mot de passe</label>
                    <input 
                        id="password" 
                        type="password" 
                        name="password" 
                        required
                        class="w-full bg-slate-700/50 border border-slate-600 rounded-lg px-4 py-3 text-white placeholder-slate-400 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 transition-all"
                        placeholder="••••••••"
                    >
                    @error('password') <p class="text-red-400 text-sm mt-1">{{ $message }}</p> @enderror
                </div>

                <!-- PASSWORD CONFIRM -->
                <div>
                    <label for="password_confirmation" class="block text-sm font-semibold text-slate-200 mb-2">Confirmer mot de passe</label>
                    <input 
                        id="password_confirmation" 
                        type="password" 
                        name="password_confirmation" 
                        required
                        class="w-full bg-slate-700/50 border border-slate-600 rounded-lg px-4 py-3 text-white placeholder-slate-400 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 transition-all"
                        placeholder="••••••••"
                    >
                    @error('password_confirmation') <p class="text-red-400 text-sm mt-1">{{ $message }}</p> @enderror
                </div>

                <!-- SUBMIT -->
                <button 
                    type="submit"
                    class="w-full bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white font-semibold py-3 px-4 rounded-lg transition-all duration-200 mt-6"
                >
                    S'inscrire
                </button>
            </form>

            <!-- LOGIN LINK -->
            <div class="mt-6 text-center border-t border-slate-700 pt-4">
                <p class="text-slate-400 text-sm">
                    Déjà inscrit?
                    <a href="{{ route('login') }}" class="text-blue-400 hover:text-blue-300 font-medium transition-colors">
                        Se connecter
                    </a>
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
