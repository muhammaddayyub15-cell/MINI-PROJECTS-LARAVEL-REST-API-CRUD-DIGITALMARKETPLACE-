<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class RegisterRequest extends FormRequest
{
    //  IZINKAN REQUEST
    //  Fungsi: Mengizinkan semua user melakukan register
    public function authorize(): bool
    {
        return true;
    }

     //  VALIDASI INPUT
     //  Fungsi: Menentukan aturan validasi data register
    public function rules(): array
    {
        return [
            'name' => 'required|string|max:100',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
            'role' => 'required|in:buyer,seller,admin'
        ];
    }

     //  CUSTOM ERROR MESSAGE
     //  Fungsi: Menampilkan pesan error yang lebih jelas
    public function messages(): array
    {
        return [
            'name.required' => 'Nama wajib diisi',

            'email.required' => 'Email wajib diisi',
            'email.email' => 'Format email tidak valid',
            'email.unique' => 'Email sudah terdaftar',

            'password.required' => 'Password wajib diisi',
            'password.min' => 'Password minimal 6 karakter',
            'password.confirmed' => 'Konfirmasi password tidak cocok',

            'role.required' => 'Role wajib diisi',
            'role.in' => 'Role harus buyer, seller, atau admin'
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


