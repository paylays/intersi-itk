<?php

namespace App\Http\Requests\LaporanKp;

use Illuminate\Foundation\Http\FormRequest;

class StoreLaporanKpRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->hasRole('mahasiswa');
    }

    public function rules(): array
    {
        return [
            'file_laporan' => 'required|file|mimes:pdf|max:5120',
        ];
    }
}
