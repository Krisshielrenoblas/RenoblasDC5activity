<?php

namespace App\Http\Controllers;

use App\Models\Inventory;
use App\Models\Product;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class InventoryController extends Controller
{
    // R — Read: List all inventories (protected by middleware)
    public function index(): Response
    {
        $inventories = Inventory::with(['product.supplier'])
            ->orderBy('id')
            ->paginate(10);

        return Inertia::render('Inventories/Index', [
            'inventories' => $inventories,
        ]);
    }

    // R — Read: Show single inventory (protected by middleware)
    public function show(Inventory $inventory): Response
    {
        $inventory->load(['product.supplier']);

        return Inertia::render('Inventories/Show', [
            'inventory' => $inventory,
        ]);
    }

    // U — Update: Edit form (protected by middleware)
    public function edit(Inventory $inventory): Response
    {
        $inventory->load(['product.supplier']);

        return Inertia::render('Inventories/Edit', [
            'inventory' => $inventory,
        ]);
    }

    // U — Update: Save changes (protected by middleware)
    public function update(Request $request, Inventory $inventory)
    {
        $validated = $request->validate([
            'quantity'          => 'required|integer|min:0',
            'min_stock'         => 'required|integer|min:0',
            'max_stock'         => 'required|integer|min:1',
            'location'          => 'nullable|string|max:255',
            'last_restocked_at' => 'nullable|date',
        ]);

        $inventory->update($validated);

        return redirect()->route('inventories.index')
            ->with('success', 'Inventory updated successfully.');
    }
}
