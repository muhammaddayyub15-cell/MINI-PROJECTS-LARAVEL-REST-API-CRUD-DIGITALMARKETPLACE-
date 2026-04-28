<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class UpdateProductRequest extends FormRequest
{
     //  IZINKAN REQUEST
     //  Fungsi: User login boleh update produk
    public function authorize(): bool
    {
        return true;
    }

     //  VALIDASI UPDATE
     //  Fungsi: Validasi field yang boleh diupdate (partial update)
    public function rules(): array
    {
        return [
            'title' => 'sometimes|string|min:3|max:150',
            'description' => 'sometimes|nullable|string',
            'stocks' => 'sometimes|integer|min:0',
            'price' => 'sometimes|numeric|min:0',
            'file_url' => 'sometimes|nullable|url'
        ];
    }

     //  CUSTOM ERROR MESSAGE
     //  Fungsi: Menampilkan pesan error yang lebih jelas
    public function messages(): array
    {
        return [
            'title.min' => 'Judul minimal 3 karakter',

            'stocks.min' => 'Stok tidak boleh negatif',

            'price.numeric' => 'Harga harus berupa angka',

            'file_url.url' => 'Format URL tidak valid'
        ];
    }

     //  HANDLE VALIDATION ERROR → 400
     //  Fungsi: Mengembalikan response JSON saat validasi gagal
    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(response()->json([
            'status' => 'error',
            'message' => 'Validasi gagal',
            'errors' => $validator->errors()
        ], 400));
    }
}