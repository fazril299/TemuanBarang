<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

// form tambah ruangan di halaman/admin/data-master.blade.php -> dipake MasterDataController@storeRoom -> MasterDataService@createRoom
class StoreRoomRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->isAdmin();
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:120', 'unique:rooms,name'],
            'description' => ['nullable', 'string', 'max:120'],
        ];
    }
}
