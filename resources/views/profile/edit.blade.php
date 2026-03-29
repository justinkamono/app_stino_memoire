@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <!-- HEADER -->
    <div class="relative overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-r from-blue-500/20 to-transparent rounded-xl blur-xl"></div>
        <div class="relative bg-gradient-to-r from-slate-800 to-slate-900 rounded-xl p-8 border border-blue-500/30">
            <h1 class="text-3xl font-bold text-white">Profil Utilisateur</h1>
            <p class="text-slate-400 mt-1">Gérez vos paramètres et votre compte</p>
        </div>
    </div>

    <!-- PROFILE INFORMATION -->
    <div class="bg-gradient-to-br from-slate-800 to-slate-900 rounded-xl p-8 border border-slate-700">
        <div class="max-w-2xl">
            @include('profile.partials.update-profile-information-form')
        </div>
    </div>

    <!-- UPDATE PASSWORD -->
    <div class="bg-gradient-to-br from-slate-800 to-slate-900 rounded-xl p-8 border border-slate-700">
        <div class="max-w-2xl">
            @include('profile.partials.update-password-form')
        </div>
    </div>

    <!-- DELETE ACCOUNT -->
    <div class="bg-gradient-to-br from-slate-800 to-slate-900 rounded-xl p-8 border border-red-500/20">
        <div class="max-w-2xl">
            @include('profile.partials.delete-user-form')
        </div>
    </div>
</div>
@endsection
