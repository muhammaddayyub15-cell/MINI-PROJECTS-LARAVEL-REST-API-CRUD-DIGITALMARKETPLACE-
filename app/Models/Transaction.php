<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Transaction extends Model
{
    protected $table = 'transactions';
    protected $primaryKey = 'transaction_id';

    //  * MASS ASSIGNMENT
    protected $fillable = [
        'buyer_id',
        'total_price',
        'status'
    ];

     // TIMESTAMP CONFIG
     // Pakai transaction_date sebagai created_at
    const CREATED_AT = 'transaction_date';
    const UPDATED_AT = null;

    public $timestamps = true;

    // CASTING
    protected $casts = [
        'transaction_id' => 'integer',
        'buyer_id' => 'integer',
        'total_price' => 'decimal:2',
        'status' => 'string',
        'transaction_date' => 'datetime'
    ];

     // RELATION: buyer (user)
    public function buyer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'buyer_id', 'user_id');
    }
    // RELATION: items in transaction
    public function items(): HasMany
    {
        return $this->hasMany(TransactionItem::class, 'transaction_id', 'transaction_id');
    }
}