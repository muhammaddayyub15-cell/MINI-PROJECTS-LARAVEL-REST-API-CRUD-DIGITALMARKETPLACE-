<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class LoginRequest extends FormRequest
{
    
    // IZINKAN LOGIN
    // Fungsi: Semua user boleh mencoba login
    public function authorize(): bool
    {
        return true;
    }

    //  VALIDASI LOGIN
    //  Fungsi: Validasi email dan password
    public function rules(): array
    {
        return [
            'email' => 'required|email',
            'password' => 'required|string|min:6'
        ];
    }

     // CUSTOM ERROR MESSAGE
     // Fungsi: Menampilkan pesan error yang lebih jelas
    public function messages(): array
    {
        return [
            'email.required' => 'Email wajib diisi',
            'email.email' => 'Format email tidak valid',
            'password.required' => 'Password wajib diisi',
            'password.min' => 'Password minimal 6 karakter'
        ];
    }

     // HANDLE VALIDATION ERROR → 400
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
