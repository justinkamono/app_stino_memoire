@extends('layouts.app')

@section('page_title', "Modifier l'utilisateur")
@section('page_description', $user->name)

@section('content')
    <div class="mb-6">
        <a href="{{ route('users.index') }}" class="text-sm text-orange-600 hover:text-orange-900 font-medium flex items-center">
            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            Retour à la liste
        </a>
    </div>

    <div class="bg-white overflow-hidden shadow-sm sm:rounded-xl border border-slate-200 max-w-3xl">
        <div class="p-8">
            <form method="POST" action="{{ route('users.update', $user) }}">
                @csrf
                @method('PUT')

                <!-- Name -->
                <div class="mb-4">
                    <label for="name" class="block text-sm font-medium text-slate-700 mb-1">Nom complet</label>
                    <input id="name" class="block w-full rounded-md border-slate-300 shadow-sm focus:border-orange-500 focus:ring-orange-500 sm:text-sm" type="text" name="name" value="{{ old('name', $user->name) }}" required autofocus />
                    @error('name') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                </div>

                <!-- Email Address -->
                <div class="mb-4">
                    <label for="email" class="block text-sm font-medium text-slate-700 mb-1">Adresse Email</label>
                    <input id="email" class="block w-full rounded-md border-slate-300 shadow-sm focus:border-orange-500 focus:ring-orange-500 sm:text-sm" type="email" name="email" value="{{ old('email', $user->email) }}" required />
                    @error('email') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                </div>

                <!-- Role -->
                <div class="mb-4">
                    <label for="role" class="block text-sm font-medium text-slate-700 mb-1">Rôle de l'utilisateur</label>
                    <select id="role" name="role" class="block w-full rounded-md border-slate-300 shadow-sm focus:border-orange-500 focus:ring-orange-500 sm:text-sm" onchange="toggleWarehouseField()">
                        <option value="client" {{ old('role', $user->role) == 'client' ? 'selected' : '' }}>Client (Accès Limité)</option>
                        <option value="manager" {{ old('role', $user->role) == 'manager' ? 'selected' : '' }}>Responsable de Magasin</option>
                        <option value="admin" {{ old('role', $user->role) == 'admin' ? 'selected' : '' }}>Administrateur (Accès Total)</option>
                    </select>
                    @error('role') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                </div>

                <!-- Warehouse (Only for Manager) -->
                <div class="mb-4" id="warehouse_container" style="display: {{ old('role', $user->role) == 'manager' ? 'block' : 'none' }};">
                    <label for="warehouse" class="block text-sm font-medium text-slate-700 mb-1">Assigner un Magasin (Entrepôt)</label>
                    <select id="warehouse" name="warehouse" class="block w-full rounded-md border-slate-300 shadow-sm focus:border-orange-500 focus:ring-orange-500 sm:text-sm">
                        <option value="">-- Sélectionnez un magasin --</option>
                        @foreach($warehouses as $wh)
                            <option value="{{ $wh }}" {{ old('warehouse', $user->warehouse) == $wh ? 'selected' : '' }}>{{ $wh }}</option>
                        @endforeach
                    </select>
                    <p class="text-xs text-slate-500 mt-1">L'utilisateur n'aura accès qu'aux données de ce magasin.</p>
                    @error('warehouse') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                </div>

                <hr class="my-6 border-slate-200">

                <h3 class="text-lg font-medium text-slate-800 mb-4">Changer le mot de passe (Optionnel)</h3>
                <p class="text-sm text-slate-500 mb-4">Laissez ces champs vides si vous ne souhaitez pas modifier le mot de passe actuel.</p>

                <!-- Password -->
                <div class="mb-4">
                    <label for="password" class="block text-sm font-medium text-slate-700 mb-1">Nouveau mot de passe</label>
                    <input id="password" class="block w-full rounded-md border-slate-300 shadow-sm focus:border-orange-500 focus:ring-orange-500 sm:text-sm" type="password" name="password" autocomplete="new-password" />
                    @error('password') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                </div>

                <!-- Confirm Password -->
                <div class="mb-6">
                    <label for="password_confirmation" class="block text-sm font-medium text-slate-700 mb-1">Confirmer le nouveau mot de passe</label>
                    <input id="password_confirmation" class="block w-full rounded-md border-slate-300 shadow-sm focus:border-orange-500 focus:ring-orange-500 sm:text-sm" type="password" name="password_confirmation" autocomplete="new-password" />
                </div>

                <div class="flex items-center justify-end mt-4 pt-4 border-t border-slate-200">
                    <button type="submit" class="inline-flex items-center px-4 py-2 bg-orange-600 border border-transparent rounded-lg font-semibold text-xs text-white uppercase tracking-widest hover:bg-orange-700 focus:bg-orange-700 active:bg-orange-900 focus:outline-none focus:ring-2 focus:ring-orange-500 focus:ring-offset-2 transition ease-in-out duration-150 shadow-sm">
                        Enregistrer les modifications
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
