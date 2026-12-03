<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

// form penyaluran di halaman/admin/penyaluran-dan-analitik.blade.php -> dipake AnalyticsDisposalController@storeDisposal -> DisposalAnalyticsService@recordDisposal
class StoreDisposalRequest extends FormRequest
{
    // wajib admin (User@isAdmin)
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->isAdmin();
    }

    public function rules(): array
    {
        return [
            'report_id' => ['required', 'exists:reports,id'],
            'action_type' => ['required', 'in:disalurkan,dibuang,didonasikan'],
            'recipient_or_destination' => ['required', 'string', 'max:255'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ];
    }
}
