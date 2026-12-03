<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

// form edit profil di halaman/profil.blade.php -> dipake ProfileController@update -> ProfileService@updateProfile
class UpdateProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:120'],
            'phone' => ['nullable', 'string', 'max:25'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Nama lengkap wajib diisi.',
            'name.max' => 'Nama lengkap maksimal 120 karakter.',
            'phone.max' => 'Nomor telepon/WhatsApp maksimal 25 karakter.',
        ];
    }
}
