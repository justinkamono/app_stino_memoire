@extends('layouts.guest')

@section('content')
<div class="flex items-center justify-center min-h-screen bg-gradient-to-br from-slate-900 via-slate-950 to-slate-900 px-4">
    <div class="w-full max-w-md">
        <!-- CARD -->
        <div class="bg-gradient-to-br from-slate-800 to-slate-900 rounded-xl p-8 border border-slate-700 shadow-2xl">
            <!-- HEADER -->
            <div class="text-center mb-8">
                <h1 class="text-3xl font-bold text-white mb-2">Réinitialiser mot de passe</h1>
                <p class="text-slate-400">Créer un nouveau mot de passe</p>
            </div>

            <form method="POST" action="{{ route('password.store') }}" class="space-y-4">
                @csrf

                <input type="hidden" name="token" value="{{ $request->route('token') }}">

                <!-- EMAIL -->
                <div>
                    <label for="email" class="block text-sm font-semibold text-slate-200 mb-2">Email</label>
                    <input 
                        id="email" 
                        type="email" 
                        name="email" 
                        value="{{ old('email', $request->email) }}" 
                        required 
                        autofocus
                        class="w-full bg-slate-700/50 border border-slate-600 rounded-lg px-4 py-3 text-white placeholder-slate-400 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 transition-all"
                    >
                    @error('email') <p class="text-red-400 text-sm mt-1">{{ $message }}</p> @enderror
                </div>

                <!-- PASSWORD -->
                <div>
                    <label for="password" class="block text-sm font-semibold text-slate-200 mb-2">Nouveau mot de passe</label>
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
                    Réinitialiser mot de passe
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
