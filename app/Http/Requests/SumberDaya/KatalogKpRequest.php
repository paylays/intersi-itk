<?php

namespace App\Http\Requests\SumberDaya;

use App\Enums\StatusKatalogKp;
use Illuminate\Foundation\Http\FormRequest;

class KatalogKpRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'status' => ['required', 'in:' . implode(',', StatusKatalogKp::values())],
        ];
    }

    public function messages(): array
    {
        return [
            'status.required' => 'Status katalog wajib dipilih.',
            'status.in' => 'Status katalog tidak valid.',
        ];
    }
}
