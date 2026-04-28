<?php

namespace App\Services;

use Firebase\JWT\JWT;
use Firebase\JWT\Key;

class JwtService
{
    protected $secret;

    public function __construct()
    {
        $this->secret = env('JWT_SECRET', 'default_secret');
    }

    // GENERATE TOKEN
    // Fungsi: Membuat JWT token dari data user
    public function generateToken($user)
    {
        $payload = [
            'iss' => "digitalmarketplace-api", // issuer
            'iat' => time(),
            'exp' => time() + 3600, // expired 1 jam
            'data' => [
                'user_id' => $user->user_id,
                'email' => $user->email,
                'role' => $user->role
            ]
        ];

        return JWT::encode($payload, $this->secret, 'HS256');
    }

    // VERIFY TOKEN
    // Fungsi: Decode dan validasi JWT token
    public function verifyToken($token)
    {
        return JWT::decode($token, new Key($this->secret, 'HS256'));
    }
}