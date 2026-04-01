<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * GET /api/products — Public endpoint, returns all active products
     */
    public function index(Request $request): JsonResponse
    {
        $query = Product::with(['supplier:id,name', 'inventory'])
            ->where('is_active', true);

        // Optional: filter by category
        if ($request->has('category')) {
            $query->where('category', $request->category);
        }

        // Optional: search by name or SKU
        if ($request->has('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('sku', 'like', '%' . $request->search . '%');
            });
        }

        $products = $query->orderBy('name')->paginate(15);

        return response()->json([
            'status'  => 'success',
            'data'    => $products->items(),
            'meta'    => [
                'current_page' => $products->currentPage(),
                'last_page'    => $products->lastPage(),
                'per_page'     => $products->perPage(),
                'total'        => $products->total(),
            ],
        ]);
    }

    /**
     * GET /api/products/{id} — Public endpoint, returns single product
     */
    public function show(int $id): JsonResponse
    {
        $product = Product::with(['supplier:id,name,email,phone', 'inventory'])
            ->where('is_active', true)
            ->find($id);

        if (!$product) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Product not found.',
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'data'   => $product,
        ]);
    }
}
