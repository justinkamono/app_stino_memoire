@extends('layouts.app')

@section('page_title', 'Créer un utilisateur')
@section('page_description', 'Ajouter un nouveau compte à la plateforme')

@section('content')
    <div class="mb-6">
        <a href="{{ route('users.index') }}" class="text-sm text-orange-600 hover:text-orange-900 font-medium flex items-center">
            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            Retour à la liste
        </a>
    </div>

    <div class="bg-white overflow-hidden shadow-sm sm:rounded-xl border border-slate-200 max-w-3xl">
        <div class="p-8">
            <form method="POST" action="{{ route('users.store') }}">
                @csrf

                <!-- Name -->
                <div class="mb-4">
                    <label for="name" class="block text-sm font-medium text-slate-700 mb-1">Nom complet</label>
                    <input id="name" class="block w-full rounded-md border-slate-300 shadow-sm focus:border-orange-500 focus:ring-orange-500 sm:text-sm" type="text" name="name" value="{{ old('name') }}" required autofocus />
                    @error('name') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                </div>

                <!-- Email Address -->
                <div class="mb-4">
                    <label for="email" class="block text-sm font-medium text-slate-700 mb-1">Adresse Email</label>
                    <input id="email" class="block w-full rounded-md border-slate-300 shadow-sm focus:border-orange-500 focus:ring-orange-500 sm:text-sm" type="email" name="email" value="{{ old('email') }}" required />
                    @error('email') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                </div>

                <!-- Role -->
                <div class="mb-4">
                    <label for="role" class="block text-sm font-medium text-slate-700 mb-1">Rôle de l'utilisateur</label>
                    <select id="role" name="role" class="block w-full rounded-md border-slate-300 shadow-sm focus:border-orange-500 focus:ring-orange-500 sm:text-sm" onchange="toggleWarehouseField()">
                        <option value="client" {{ old('role') == 'client' ? 'selected' : '' }}>Client (Accès Limité)</option>
                        <option value="manager" {{ old('role') == 'manager' ? 'selected' : '' }}>Responsable de Magasin</option>
                        <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Administrateur (Accès Total)</option>
                    </select>
                    @error('role') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                </div>

                <!-- Warehouse (Only for Manager) -->
                <div class="mb-4" id="warehouse_container" style="display: {{ old('role') == 'manager' ? 'block' : 'none' }};">
                    <label for="warehouse" class="block text-sm font-medium text-slate-700 mb-1">Assigner un Magasin (Entrepôt)</label>
                    <select id="warehouse" name="warehouse" class="block w-full rounded-md border-slate-300 shadow-sm focus:border-orange-500 focus:ring-orange-500 sm:text-sm">
                        <option value="">-- Sélectionnez un magasin --</option>
                        @foreach($warehouses as $wh)
                            <option value="{{ $wh }}" {{ old('warehouse') == $wh ? 'selected' : '' }}>{{ $wh }}</option>
                        @endforeach
                    </select>
                    <p class="text-xs text-slate-500 mt-1">L'utilisateur n'aura accès qu'aux données de ce magasin.</p>
                    @error('warehouse') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                </div>

                <!-- Password -->
                <div class="mb-4">
                    <label for="password" class="block text-sm font-medium text-slate-700 mb-1">Mot de passe</label>
                    <input id="password" class="block w-full rounded-md border-slate-300 shadow-sm focus:border-orange-500 focus:ring-orange-500 sm:text-sm" type="password" name="password" required autocomplete="new-password" />
                    @error('password') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                </div>

                <!-- Confirm Password -->
                <div class="mb-6">
                    <label for="password_confirmation" class="block text-sm font-medium text-slate-700 mb-1">Confirmer le mot de passe</label>
                    <input id="password_confirmation" class="block w-full rounded-md border-slate-300 shadow-sm focus:border-orange-500 focus:ring-orange-500 sm:text-sm" type="password" name="password_confirmation" required autocomplete="new-password" />
                </div>

                <div class="flex items-center justify-end mt-4 pt-4 border-t border-slate-200">
                    <button type="submit" class="inline-flex items-center px-4 py-2 bg-orange-600 border border-transparent rounded-lg font-semibold text-xs text-white uppercase tracking-widest hover:bg-orange-700 focus:bg-orange-700 active:bg-orange-900 focus:outline-none focus:ring-2 focus:ring-orange-500 focus:ring-offset-2 transition ease-in-out duration-150 shadow-sm">
                        Créer l'utilisateur
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection

@section('scripts')
<script>
    function toggleWarehouseField() {
        var roleSelect = document.getElementById('role');
        var warehouseContainer = document.getElementById('warehouse_container');
        
        if (roleSelect.value === 'manager') {
            warehouseContainer.style.display = 'block';
        } else {
            warehouseContainer.style.display = 'none';
            document.getElementById('warehouse').value = '';
        }
    }
</script>
@endsection
