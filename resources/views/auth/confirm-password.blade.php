@extends('layouts.guest')

@section('content')
<div class="flex items-center justify-center min-h-screen bg-gradient-to-br from-slate-900 via-slate-950 to-slate-900 px-4">
    <div class="w-full max-w-md">
        <!-- CARD -->
        <div class="bg-gradient-to-br from-slate-800 to-slate-900 rounded-xl p-8 border border-slate-700 shadow-2xl">
            <!-- HEADER -->
            <div class="text-center mb-8">
                <svg class="w-16 h-16 text-yellow-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                </svg>
                <h1 class="text-3xl font-bold text-white mb-2">Confirmer accès</h1>
                <p class="text-slate-400">Action sensible détectée</p>
            </div>

            @if (session('status') == 'confirmation-link-sent')
                <div class="mb-4 p-4 rounded-lg bg-green-500/10 border border-green-500/20">
                    <p class="text-green-400 text-sm">Un lien de confirmation a été envoyé par email.</p>
                </div>
            @endif

            <p class="text-slate-400 text-sm mb-6 text-center">
                Veuillez confirmer votre accès à votre compte avant de continuer.
            </p>

            <form method="POST" action="{{ route('confirmation.send') }}" class="space-y-4">
                @csrf

                <button 
                    type="submit"
                    class="w-full bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white font-semibold py-3 px-4 rounded-lg transition-all duration-200"
                >
                    Envoyer lien de confirmation
                </button>

                <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                    @csrf
                    <button 
                        type="submit"
                        class="w-full bg-slate-700 hover:bg-slate-600 text-white font-semibold py-3 px-4 rounded-lg transition-all duration-200"
                    >
                        Déconnexion
                    </button>
                </form>
            </form>
        </div>
    </div>
</div>
@endsection
