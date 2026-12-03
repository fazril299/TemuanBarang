<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

// form edit kategori di halaman/admin/data-master.blade.php -> dipake MasterDataController@updateCategory -> MasterDataService@updateCategory
class UpdateCategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->isAdmin();
    }

    public function rules(): array
    {
        // ambil ID kategori dr route biar unique-nya ngecualiin diri sendiri
        $categoryId = $this->route('category')?->id;

        return [
            'name' => ['required', 'string', 'max:100', Rule::unique('categories', 'name')->ignore($categoryId)],
            'description' => ['nullable', 'string', 'max:255'],
        ];
    }
}
