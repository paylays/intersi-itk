<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AssignPembimbingRequest extends FormRequest
{

    public function rules(): array
    {
        return [
            'pendaftaran_id' => ['required', 'exists:pendaftaran_kps,id'],
            'dosen_id' => ['nullable', 'exists:dosens,id'],
        ];
    }
    
    public function messages(): array
    {
        return [
            'pendaftaran_id.required' => 'Data pendaftaran mahasiswa tidak valid.',
            'dosen_id.exists' => 'Dosen yang dipilih tidak ditemukan.',
        ];
    }
}
