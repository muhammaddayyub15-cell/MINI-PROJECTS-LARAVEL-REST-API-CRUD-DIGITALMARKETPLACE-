<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    protected $table = 'products';
    protected $primaryKey = 'product_id';

    // Primary key dikenali dengan benar
    public $incrementing = true;
    protected $keyType = 'int';


    protected $fillable = [
        'user_id',
        'category_id',
        'title',
        'description',
        'stocks',
        'price',
        'file_url'
    ];

    // TIMESTAMP
    // Fungsi: Mengaktifkan created_at
    public $timestamps = true;

     // CASTING DATA
     // Fungsi: Menentukan tipe data
    protected $casts = [
        'price' => 'decimal:2',
        'stocks' => 'integer'
    ];

    // RELATION: Product milik user (seller)
    // Fungsi: Mendapatkan data pemilik produk
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }

    // RELATION: Product punya kategori
    // Fungsi: Mendapatkan kategori produk
    public function category(): BelongsTo
    {
        return $this->belongsTo(ProductCategory::class, 'category_id', 'category_id');
    }

     // RELATION: Product muncul di transaction items
     // Fungsi: Mengetahui transaksi terkait produk
    public function transactionItems(): HasMany
    {
        return $this->hasMany(TransactionItem::class, 'product_id', 'product_id');
    }

    // DEBUG HELPER (OPTIONAL)
    // Fungsi: membantu debug ID di database

    public static function debugIds()
    {
        return self::pluck('product_id');
    }
}