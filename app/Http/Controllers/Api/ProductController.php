<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;

class ProductController extends Controller
{
    /**
     * GET /api/products
     * Public - list semua produk
     */
    public function index()
    {
        return response()->json(
            Product::with('user')->get()
        );
    }

    /**
     * GET /api/products/{id}
     * Public - detail produk
     */
    public function show(Product $product)
    {
        return response()->json($product);
    }

    /**
     * POST /api/products
     * Protected - tambah produk (login required)
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'price' => 'required|numeric',
            'description' => 'nullable',
        ]);

        $product = Product::create([
            'user_id' => $request->user()->id,
            'name' => $request->name,
            'description' => $request->description,
            'price' => $request->price,
        ]);

        return response()->json([
            'message' => 'Produk berhasil ditambahkan',
            'product' => $product
        ], 201);
    }

    /**
     * PUT /api/products/{id}
     * Protected - update produk
     */
    public function update(Request $request, Product $product)
    {
        $product->update($request->only([
            'name',
            'description',
            'price'
        ]));

        return response()->json([
            'message' => 'Produk berhasil diperbarui',
            'product' => $product
        ]);
    }

    /**
     * DELETE /api/products/{id}
     * Protected - hapus produk
     */
    public function destroy(Product $product)
    {
        $product->delete();

        return response()->json([
            'message' => 'Produk berhasil dihapus'
        ]);
    }
}
