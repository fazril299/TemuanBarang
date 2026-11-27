<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class LoginRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nis' => ['required_without:email', 'nullable', 'string', 'max:255'],
            'email' => ['required_without:nis', 'nullable', 'string', 'max:255'],
            'password' => ['required', 'string'],
            'remember' => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'nis.required_without' => 'NIS wajib diisi untuk masuk.',
            'password.required' => 'Kata sandi wajib diisi.',
        ];
    }
}
