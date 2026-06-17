<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Stock;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;

class UserController extends Controller
{
    /**
     * Display a listing of the users.
     */
    public function index()
    {
        $users = User::orderBy('created_at', 'desc')->get();
        return view('users.index', compact('users'));
    }

    /**
     * Show the form for creating a new user.
     */
    public function create()
    {
        // Get unique warehouses from stocks table and the new Warehouse table
        $stockWarehouses = Stock::whereNotNull('warehouse')->distinct()->pluck('warehouse')->toArray();
        $adminWarehouses = \App\Models\Warehouse::pluck('name')->toArray();
        
        $warehouses = array_unique(array_merge($stockWarehouses, $adminWarehouses));
        sort($warehouses);

        return view('users.create', compact('warehouses'));
    }

    /**
     * Store a newly created user in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'role' => ['required', 'string', 'in:admin,manager,client'],
            'warehouse' => ['nullable', 'string', 'required_if:role,manager'],
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'warehouse' => $request->role === 'manager' ? $request->warehouse : null,
        ]);

        return redirect()->route('users.index')->with('success', 'Utilisateur créé avec succès.');
    }

    /**
     * Show the form for editing the specified user.
     */
    public function edit(User $user)
    {
        $stockWarehouses = Stock::whereNotNull('warehouse')->distinct()->pluck('warehouse')->toArray();
        $adminWarehouses = \App\Models\Warehouse::pluck('name')->toArray();
        
        $warehouses = array_unique(array_merge($stockWarehouses, $adminWarehouses));
        sort($warehouses);

        return view('users.edit', compact('user', 'warehouses'));
    }

    /**
     * Update the specified user in storage.
     */
    public function update(Request $request, User $user)
    {
        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class.',email,'.$user->id],
            'role' => ['required', 'string', 'in:admin,manager,client'],
            'warehouse' => ['nullable', 'string', 'required_if:role,manager'],
        ];

        if ($request->filled('password')) {
            $rules['password'] = ['confirmed', Rules\Password::defaults()];
        }

        $request->validate($rules);

        $user->name = $request->name;
        $user->email = $request->email;
        $user->role = $request->role;
        $user->warehouse = $request->role === 'manager' ? $request->warehouse : null;

        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        return redirect()->route('users.index')->with('success', 'Utilisateur mis à jour avec succès.');
    }

    /**
     * Remove the specified user from storage.
     */
    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return redirect()->route('users.index')->with('error', 'Vous ne pouvez pas supprimer votre propre compte.');
        }

        $user->delete();

        return redirect()->route('users.index')->with('success', 'Utilisateur supprimé.');
    }

    /**
     * Downgrade a manager to a client.
     */
    public function revoke(User $user)
    {
        if ($user->role !== 'manager') {
            return redirect()->route('users.index')->with('error', "Cet utilisateur n'est pas un responsable.");
        }

        $user->role = 'client';
        $user->warehouse = null;
        $user->save();

        return redirect()->route('users.index')->with('success', "Le responsable a été rétrogradé au rôle de client.");
    }
}
