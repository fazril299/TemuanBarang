<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

// form tambah kategori di halaman/admin/data-master.blade.php -> dipake MasterDataController@storeCategory -> MasterDataService@createCategory
class StoreCategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->isAdmin();
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:100', 'unique:categories,name'],
            'description' => ['nullable', 'string', 'max:255'],
        ];
    }
}
