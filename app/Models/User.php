<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Hash;
use Tymon\JWTAuth\Contracts\JWTSubject;

class User extends Authenticatable implements JWTSubject
{
    use Notifiable;

    protected $table = 'users';
    protected $primaryKey = 'user_id';


    // MASS ASSIGNMENT
    protected $fillable = [
        'name',
        'email',
        'password',
        'role'
    ];

    // HIDDEN FIELDS (API RESPONSE)
    protected $hidden = [
        'password',
        'remember_token'
    ];

     // CASTING
    protected $casts = [
        'user_id' => 'integer',
        'name' => 'string',
        'email' => 'string',
        'role' => 'string',
        'created_at' => 'datetime'
    ];

    // TIMESTAMPS
    //  Hanya created_at ada di DB
    public $timestamps = false;

    // AUTO HASH PASSWORD (OPTIONAL HELPER)
    public function setPasswordAttribute($value)
    {
        // Menghindari DOUBLE HASH
        if (!empty($value) && strlen($value) < 60) {
            $this->attributes['password'] = Hash::make($value);
        } else {
            $this->attributes['password'] = $value;
        }
    }

     // RELATION: USER (SELLER) -> PRODUCTS
    public function products(): HasMany
    {
        return $this->hasMany(Product::class, 'user_id', 'user_id');
    }

    // RELATION: USER (BUYER) -> TRANSACTIONS
    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class, 'buyer_id', 'user_id');
    }

    // JWT REQUIRED METHODS

    // IDENTIFIER
    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    // CUSTOM CLAIMS
    public function getJWTCustomClaims()
    {
        return [];
    }
}