<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

class TransactionController extends Controller
{
    // GET TRANSACTION DETAIL (JOIN MULTI TABLE)
    //  Fungsi: Menggabungkan data user, product, category, dan transaction
    public function detail()
    {
        // QUERY JOIN MULTI TABLE
        $data = DB::table('transactions')
            ->join('users', 'transactions.buyer_id', '=', 'users.user_id')
            ->join('transaction_items', 'transactions.transaction_id', '=', 'transaction_items.transaction_id')
            ->join('products', 'transaction_items.product_id', '=', 'products.product_id')
            ->join('product_category', 'products.category_id', '=', 'product_category.category_id')
            ->select(
                'transactions.transaction_id',
                'transactions.transaction_date',
                'users.name as buyer_name',
                'products.product_id',
                'products.title as product_name',
                'product_category.name as category_name',
                'transaction_items.quantity',
                'transaction_items.price',
                'transactions.total_price',
                'transactions.status'
            )
            ->orderBy('transactions.transaction_id', 'desc')
            ->get();

        // RESPONSE
        return response()->json([
            'status' => 'success',
            'message' => 'Data transaksi berhasil diambil',
            'data' => $data
        ]);
    }

    // SUMMARY TRANSACTION
    // Fungsi: Ringkasan total transaksi (dashboard)
    public function summary()
    {
        $totalTransaction = DB::table('transactions')->count();

        $totalRevenue = DB::table('transactions')->sum('total_price');

        $totalBuyer = DB::table('transactions')
            ->distinct('buyer_id')
            ->count('buyer_id');

        // RESPONSE
        return response()->json([
            'status' => 'success',
            'message' => 'Transaction summary berhasil diambil',
            'data' => [
                'total_transaction' => $totalTransaction,
                'total_revenue' => $totalRevenue,
                'total_buyer' => $totalBuyer
            ]
        ]);
    }
}