@extends('layouts.guest')

@section('content')
<div class="flex items-center justify-center min-h-screen bg-gradient-to-br from-slate-900 via-slate-950 to-slate-900 px-4">
    <div class="w-full max-w-md">
        <!-- CARD -->
        <div class="bg-gradient-to-br from-slate-800 to-slate-900 rounded-xl p-8 border border-slate-700 shadow-2xl">
            <!-- HEADER -->
            <div class="text-center mb-8">
                <svg class="w-16 h-16 text-green-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <h1 class="text-3xl font-bold text-white mb-2">Email vérifié!</h1>
                <p class="text-slate-400">Votre compte est maintenant actif</p>
            </div>

            <div class="bg-green-500/10 border border-green-500/20 rounded-lg p-4 mb-6">
                <p class="text-green-400 text-sm text-center">
                    Merci d'avoir confirmé votre adresse email.
                </p>
            </div>

            <!-- SUBMIT -->
            <a 
                href="{{ route('dashboard') }}"
                class="w-full block text-center bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white font-semibold py-3 px-4 rounded-lg transition-all duration-200"
            >
                Aller au dashboard
            </a>
        </div>
    </div>
</div>
@endsection
