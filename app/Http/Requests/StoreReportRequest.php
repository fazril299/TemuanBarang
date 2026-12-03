<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

// form dr halaman/laporan/buat-laporan.blade.php -> dipake ReportController@store lalu lempar ke ReportService@createReport
class StoreReportRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'type' => ['required', 'in:lost,found'], // hilang atau temuan
            'item_name' => ['required', 'string', 'max:255'],
            'category_id' => ['required', 'exists:categories,id'], // cek tabel Category.php
            'room_id' => ['nullable', 'exists:rooms,id'], // cek tabel Room.php
            'location' => ['required', 'string', 'max:255'],
            'report_date' => ['required', 'date'],
            'storage_location' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
            'photos' => ['nullable', 'array', 'max:5'],
            'photos.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
            'primary_photo_index' => ['nullable', 'integer', 'min:0'],
            'linked_report_code' => ['nullable', 'string', 'max:36'], // kode laporan hilang asal (kalo dr auto-prefill)
        ];
    }
}
