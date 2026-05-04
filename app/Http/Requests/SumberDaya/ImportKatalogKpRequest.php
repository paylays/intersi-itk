<?php

namespace App\Http\Requests\SumberDaya;

use Illuminate\Foundation\Http\FormRequest;

class ImportKatalogKpRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'file' => ['required', 'file', 'mimes:xlsx,xls', 'max:10240'],
        ];
    }

    public function messages(): array
    {
        return [
            'file.required' => 'File Excel wajib diunggah.',
            'file.file' => 'File import tidak valid.',
            'file.mimes' => 'File import harus berekstensi .xlsx atau .xls.',
            'file.max' => 'Ukuran file maksimal 10MB.',
        ];
    }
}
