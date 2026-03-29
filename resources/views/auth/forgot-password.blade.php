@extends('layouts.guest')

@section('content')
<div class="flex items-center justify-center min-h-screen bg-gradient-to-br from-slate-900 via-slate-950 to-slate-900 px-4">
    <div class="w-full max-w-md">
        <!-- CARD -->
        <div class="bg-gradient-to-br from-slate-800 to-slate-900 rounded-xl p-8 border border-slate-700 shadow-2xl">
            <!-- HEADER -->
            <div class="text-center mb-8">
                <h1 class="text-3xl font-bold text-white mb-2">Mot de passe oublié?</h1>
                <p class="text-slate-400">Réinitialiser votre mot de passe</p>
            </div>

            @if (session('status'))
                <div class="mb-4 p-4 rounded-lg bg-green-500/10 border border-green-500/20">
                    <p class="text-green-400 text-sm">{{ session('status') }}</p>
                </div>
            @endif

            <form method="POST" action="{{ route('password.email') }}" class="space-y-6">
                @csrf

                <!-- EMAIL -->
                <div>
                    <label for="email" class="block text-sm font-semibold text-slate-200 mb-2">Email</label>
                    <input 
                        id="email" 
                        type="email" 
                        name="email" 
                        value="{{ old('email') }}" 
                        required 
                        autofocus
                        class="w-full bg-slate-700/50 border border-slate-600 rounded-lg px-4 py-3 text-white placeholder-slate-400 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 transition-all"
                        placeholder="your@email.com"
                    >
                    @error('email') <p class="text-red-400 text-sm mt-1">{{ $message }}</p> @enderror
                </div>

                <p class="text-slate-400 text-sm">Nous vous enverrons un lien de réinitialisation par email.</p>

                <!-- SUBMIT -->
                <button 
                    type="submit"
                    class="w-full bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white font-semibold py-3 px-4 rounded-lg transition-all duration-200"
                >
                    Envoyer lien
                </button>
            </form>

            <!-- BACK LINK -->
            <div class="mt-6 text-center border-t border-slate-700 pt-4">
                <a href="{{ route('login') }}" class="text-blue-400 hover:text-blue-300 text-sm font-medium transition-colors">
                    Retour à connexion
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
