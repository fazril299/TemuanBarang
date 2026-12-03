<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

// form modal klaim di halaman/laporan/detail-barang.blade.php -> dipake ClaimController@store -> ClaimService@submitClaim
class StoreClaimRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'ownership_description' => ['required', 'string', 'min:10', 'max:2000'], // Minimal 10 huruf agar ciri rahasia jelas
            'proof_description' => ['nullable', 'string', 'max:2000'],
            'proof_photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'], // Foto bukti privat maks. 3 MB
        ];
    }
}
