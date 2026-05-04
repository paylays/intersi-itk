<?php

namespace App\Http\Requests\Pengajuan;

use Illuminate\Foundation\Http\FormRequest;

class UpdateSuratPermohonanKpRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'nama_mitra'                   => ['required', 'string', 'max:255'],
            'alamat_mitra'                 => ['required', 'string'],
            'transkrip_nilai'              => ['nullable', 'file', 'mimes:pdf', 'max:2048'],
            'proposal_kp'                  => ['nullable', 'file', 'mimes:pdf', 'max:5120'],
            'screenshot_persetujuan_mitra' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'],
        ];
    }

    public function messages(): array
    {
        return [
            'nama_mitra.required'   => 'Nama mitra wajib diisi.',
            'alamat_mitra.required' => 'Alamat mitra wajib diisi.',
        ];
    }
}
