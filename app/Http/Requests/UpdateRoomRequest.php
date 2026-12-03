<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

// form edit ruangan di halaman/admin/data-master.blade.php -> dipake MasterDataController@updateRoom -> MasterDataService@updateRoom
class UpdateRoomRequest extends FormRequest
{
    // cek role admin via User@isAdmin
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->isAdmin();
    }

    public function rules(): array
    {
        // ambil ID ruangan dr route biar unique-nya ngecualiin diri sendiri
        $roomId = $this->route('room')?->id;

        return [
            'name' => ['required', 'string', 'max:120', Rule::unique('rooms', 'name')->ignore($roomId)],
            'description' => ['nullable', 'string', 'max:120'],
        ];
    }
}
