<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ProductController extends Controller
{
    // R — Read: List all products (protected by middleware)
    public function index(): Response
    {
        $products = Product::with(['supplier', 'inventory'])
            ->orderBy('name')
            ->paginate(10);

        return Inertia::render('Products/Index', [
            'products' => $products,
        ]);
    }

    // Create form
    public function create(): Response
    {
        $suppliers = Supplier::where('is_active', true)->get(['id', 'name']);

        return Inertia::render('Products/Create', [
            'suppliers' => $suppliers,
        ]);
    }

    // Store new product + auto-create inventory
    public function store(Request $request)
    {
        $validated = $request->validate([
            'supplier_id' => 'required|exists:suppliers,id',
            'name'        => 'required|string|max:255',
            'sku'         => 'required|string|max:100|unique:products,sku',
            'description' => 'nullable|string',
            'price'       => 'required|numeric|min:0',
            'category'    => 'nullable|string|max:100',
            'is_active'   => 'boolean',
            // Inventory fields
            'quantity'    => 'required|integer|min:0',
            'min_stock'   => 'required|integer|min:0',
            'max_stock'   => 'required|integer|min:1',
            'location'    => 'nullable|string|max:255',
        ]);

        $product = Product::create([
            'supplier_id' => $validated['supplier_id'],
            'name'        => $validated['name'],
            'sku'         => $validated['sku'],
            'description' => $validated['description'] ?? null,
            'price'       => $validated['price'],
            'category'    => $validated['category'] ?? null,
            'is_active'   => $validated['is_active'] ?? true,
        ]);

        // Auto-create inventory record for this product
        $product->inventory()->create([
            'quantity'  => $validated['quantity'],
            'min_stock' => $validated['min_stock'],
            'max_stock' => $validated['max_stock'],
            'location'  => $validated['location'] ?? null,
        ]);

        return redirect()->route('products.index')
            ->with('success', 'Product created successfully.');
    }

    // R — Read: Show a single product (protected by middleware)
    public function show(Product $product): Response
    {
        $product->load(['supplier', 'inventory']);

        return Inertia::render('Products/Show', [
            'product' => $product,
        ]);
    }

    // U — Update: Edit form (protected by middleware)
    public function edit(Product $product): Response
    {
        $product->load(['supplier', 'inventory']);
        $suppliers = Supplier::where('is_active', true)->get(['id', 'name']);

        return Inertia::render('Products/Edit', [
            'product'   => $product,
            'suppliers' => $suppliers,
        ]);
    }

    // U — Update: Save changes (protected by middleware)
    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'supplier_id' => 'required|exists:suppliers,id',
            'name'        => 'required|string|max:255',
            'sku'         => 'required|string|max:100|unique:products,sku,' . $product->id,
            'description' => 'nullable|string',
            'price'       => 'required|numeric|min:0',
            'category'    => 'nullable|string|max:100',
            'is_active'   => 'boolean',
            // Inventory fields
            'quantity'    => 'required|integer|min:0',
            'min_stock'   => 'required|integer|min:0',
            'max_stock'   => 'required|integer|min:1',
            'location'    => 'nullable|string|max:255',
        ]);

        $product->update([
            'supplier_id' => $validated['supplier_id'],
            'name'        => $validated['name'],
            'sku'         => $validated['sku'],
            'description' => $validated['description'] ?? null,
            'price'       => $validated['price'],
            'category'    => $validated['category'] ?? null,
            'is_active'   => $validated['is_active'] ?? true,
        ]);

        $product->inventory()->updateOrCreate(
            ['product_id' => $product->id],
            [
                'quantity'  => $validated['quantity'],
                'min_stock' => $validated['min_stock'],
                'max_stock' => $validated['max_stock'],
                'location'  => $validated['location'] ?? null,
            ]
        );

        return redirect()->route('products.index')
            ->with('success', 'Product updated successfully.');
    }

    // Delete product
    public function destroy(Product $product)
    {
        $product->delete();

        return redirect()->route('products.index')
            ->with('success', 'Product deleted successfully.');
    }
}
