<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TransactionItem extends Model
{
    protected $table = 'transaction_items';
    protected $primaryKey = 'item_id';

    // MASS ASSIGNMENT
    protected $fillable = [
        'transaction_id',
        'product_id',
        'price',
        'quantity'
    ];

     // NO TIMESTAMPS
    public $timestamps = false;

    //  * CASTING
    protected $casts = [
        'item_id' => 'integer',
        'transaction_id' => 'integer',
        'product_id' => 'integer',
        'price' => 'decimal:2',
        'quantity' => 'integer'
    ];

    //  RELATION: belongs to transaction
    public function transaction(): BelongsTo
    {
        return $this->belongsTo(Transaction::class, 'transaction_id', 'transaction_id');
    }

     //  RELATION: belongs to product
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'product_id', 'product_id');
    }
}