<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Models\Product;
use Illuminate\Support\Facades\Cache;

class ProductApiController extends Controller
{
    // GET ALL PRODUCTS
    // Fungsi: Mengambil semua data produk + caching (TTL 60 detik)
    public function index()
    {
        $products = Cache::remember('products_all', 60, function () {
            return Product::with(['user', 'category'])->get();
        });

        return response()->json([
            'status' => 'success',
            'message' => 'Data produk berhasil diambil',
            'data' => $products
        ]);
    }

    // CREATE PRODUCT
    // Fungsi: Menambahkan produk baru (protected endpoint)
    public function store(StoreProductRequest $request)
    {
        $user = auth()->user();

        $product = Product::create([
            'user_id' => $user->user_id,
            'category_id' => $request->category_id,
            'title' => $request->title,
            'description' => $request->description,
            'stocks' => $request->stocks,
            'price' => $request->price,
            'file_url' => $request->file_url
        ]);

        // CLEAR CACHE
        Cache::forget('products_all');

        return response()->json([
            'status' => 'success',
            'message' => 'Produk berhasil ditambahkan',
            'data' => $product
        ]);
    }

    // DETAIL PRODUCT
    // Fungsi: Menampilkan detail produk berdasarkan ID
    public function show($id)
    {
        $id = (int) $id;

        // Gunakan find agar pasti sesuai primary key
        $product = Product::find($id);

        if (!$product) {
            return response()->json([
                'status' => 'error',
                'message' => 'Produk tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Detail produk berhasil diambil',
            'data' => $product
        ]);
    }

    // UPDATE PRODUCT
    // Fungsi: Mengupdate data produk berdasarkan ID
    public function update(UpdateProductRequest $request, $id)
    {
        $id = (int) $id;

        // FIX: gunakan find
        $product = Product::find($id);

        if (!$product) {
            return response()->json([
                'status' => 'error',
                'message' => 'Produk tidak ditemukan'
            ], 404);
        }

        $product->update($request->validated());

        // CLEAR CACHE
        Cache::forget('products_all');

        return response()->json([
            'status' => 'success',
            'message' => 'Produk berhasil diupdate',
            'data' => $product
        ]);
    }

    // DELETE PRODUCT
    // Fungsi: Menghapus produk berdasarkan ID
    public function destroy($id)
    {
        $id = (int) $id;

        // FIX: gunakan find
        $product = Product::find($id);

        if (!$product) {
            return response()->json([
                'status' => 'error',
                'message' => 'Produk tidak ditemukan'
            ], 404);
        }

        $product->delete();

        // CLEAR CACHE
        Cache::forget('products_all');

        return response()->json([
            'status' => 'success',
            'message' => 'Produk berhasil dihapus'
        ]);
    }

    // COUNT PRODUCT BY SELLER
    // Fungsi: Menghitung jumlah produk per user/seller
   public function countBySeller()
{
    $data = Product::selectRaw('user_id, COUNT(*) as total_products')
        ->groupBy('user_id')
        ->get();

    return response()->json([
        'status' => 'success',
        'data' => $data
    ]);
}
}