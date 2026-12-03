<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

// form serah terima di halaman/admin/klaim-dan-verifikasi.blade.php -> dipake DashboardController@recordReturn/@recordDirectReturn -> ReturnService.php
class StoreReturnRequest extends FormRequest
{
    // wajib admin (User@isAdmin)
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->isAdmin();
    }

    public function rules(): array
    {
        return [
            'return_date' => ['required', 'date'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ];
    }
}
