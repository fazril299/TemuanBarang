<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

// form dr halaman/laporan/edit-laporan.blade.php -> dipake ReportController@update lalu ke ReportService@updateReport
class UpdateReportRequest extends FormRequest
{
    // cek izin edit ke ReportPolicy@update
    public function authorize(): bool
    {
        $report = $this->route('report');

        return auth()->check() && $report && auth()->user()->can('update', $report);
    }

    public function rules(): array
    {
        return [
            'item_name' => ['required', 'string', 'max:255'],
            'category_id' => ['required', 'exists:categories,id'],
            'room_id' => ['nullable', 'exists:rooms,id'],
            'location' => ['required', 'string', 'max:255'],
            'report_date' => ['required', 'date'],
            'storage_location' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
        ];
    }
}
