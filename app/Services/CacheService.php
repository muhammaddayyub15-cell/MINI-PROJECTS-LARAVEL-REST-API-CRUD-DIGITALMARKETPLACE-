<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;

class CacheService
{
    protected $ttl = 60; // 60 detik

    // GET CACHE
    // Fungsi: Ambil data dari cache
    public function get($key)
    {
        return Cache::get($key);
    }

    // SET CACHE
    // Fungsi: Simpan data ke cache
    public function set($key, $data)
    {
        Cache::put($key, $data, $this->ttl);
    }

    // REMEMBER CACHE
    // Fungsi: Ambil cache atau query jika tidak ada
    public function remember($key, $callback)
    {
        return Cache::remember($key, $this->ttl, $callback);
    }

    // CLEAR CACHE
    // Fungsi: Hapus cache tertentu
    public function forget($key)
    {
        Cache::forget($key);
    }
}