<?php

namespace App\Http\Controllers;

use App\Models\Warehouse;
use Illuminate\Http\Request;

class WarehouseController extends Controller
{
    /**
     * Display a listing of the warehouses.
     */
    public function index()
    {
        $warehouses = Warehouse::orderBy('name', 'asc')->get();
        return view('warehouses.index', compact('warehouses'));
    }

    /**
     * Show the form for creating a new warehouse.
     */
    public function create()
    {
        return view('warehouses.create');
    }

    /**
     * Store a newly created warehouse in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:warehouses,name'],
            'location' => ['nullable', 'string', 'max:255'],
        ]);

        Warehouse::create([
            'name' => strtoupper($request->name),
            'location' => $request->location,
        ]);

        return redirect()->route('warehouses.index')->with('success', 'Magasin créé avec succès.');
    }

    /**
     * Show the form for editing the specified warehouse.
     */
    public function edit(Warehouse $warehouse)
    {
        return view('warehouses.edit', compact('warehouse'));
    }

    /**
     * Update the specified warehouse in storage.
     */
    public function update(Request $request, Warehouse $warehouse)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:warehouses,name,' . $warehouse->id],
            'location' => ['nullable', 'string', 'max:255'],
        ]);

        $warehouse->update([
            'name' => strtoupper($request->name),
            'location' => $request->location,
        ]);

        return redirect()->route('warehouses.index')->with('success', 'Magasin mis à jour avec succès.');
    }

    /**
     * Remove the specified warehouse from storage.
     */
    public function destroy(Warehouse $warehouse)
    {
        $warehouse->delete();
        return redirect()->route('warehouses.index')->with('success', 'Magasin supprimé avec succès.');
    }
}
