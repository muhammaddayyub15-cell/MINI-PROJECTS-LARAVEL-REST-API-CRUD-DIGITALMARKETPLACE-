<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class StoreProductRequest extends FormRequest
{
     //  IZINKAN REQUEST
     //  Fungsi: User login boleh membuat produk
    public function authorize(): bool
    {
        return true;
    }

     //  VALIDASI INPUT PRODUCT
     //  Fungsi: Validasi data saat membuat produk
    public function rules(): array
    {
        return [
            // user_id DIHAPUS (ambil dari auth)

            'category_id' => 'required|integer|exists:product_category,category_id',
            'title' => 'required|string|min:3|max:150',
            'description' => 'nullable|string',
            'stocks' => 'required|integer|min:0',
            'price' => 'required|numeric|min:0',
            'file_url' => 'nullable|string'
        ];
    }

    // CUSTOM ERROR MESSAGE
    //  Fungsi: Menampilkan pesan error yang lebih jelas
    public function messages(): array
    {
        return [
            'category_id.required' => 'Kategori wajib diisi',
            'category_id.exists' => 'Kategori tidak ditemukan',

            'title.required' => 'Judul produk wajib diisi',
            'title.min' => 'Judul minimal 3 karakter',

            'stocks.required' => 'Stok wajib diisi',
            'stocks.min' => 'Stok tidak boleh negatif',

            'price.required' => 'Harga wajib diisi',
            'price.numeric' => 'Harga harus berupa angka',

            'file_url.url' => 'Format URL tidak valid'
        ];
    }

    //  HANDLE VALIDATION ERROR → 400
    // Fungsi: Mengembalikan response JSON saat validasi gagal
    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(response()->json([
            'status' => 'error',
            'message' => 'Validasi gagal',
            'errors' => $validator->errors()
        ], 400));
    }
}