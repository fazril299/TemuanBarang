<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

// form dr halaman/masuk.blade.php -> dipake AuthController@login lalu dikirim ke AuthService.php
class LoginRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nis' => ['required', 'string', 'max:255'],
            'password' => ['required', 'string'],
            'remember' => ['nullable', 'boolean'],
        ];
    }

    // Pesan error berbahasa Indonesia jika input kosong
    public function messages(): array
    {
        return [
            'nis.required' => 'NIS wajib diisi untuk masuk.',
            'password.required' => 'Kata sandi wajib diisi.',
        ];
    }
}
