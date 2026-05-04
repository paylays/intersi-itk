<?php

namespace App\Http\Requests\Pengajuan;

use Illuminate\Foundation\Http\FormRequest;

class StoreSuratPermohonanKpRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'nama_mitra'                    => ['required', 'string', 'max:255'],
            'alamat_mitra'                  => ['required', 'string'],
            'form_kp001'                    => ['nullable', 'file', 'mimes:pdf', 'max:2048'],
            'transkrip_nilai'               => ['required', 'file', 'mimes:pdf', 'max:2048'],
            'proposal_kp'                   => ['required', 'file', 'mimes:pdf', 'max:5120'],
            'screenshot_persetujuan_mitra'  => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'],
        ];
    }

    public function messages(): array
    {
        return [
            'nama_mitra.required'    => 'Nama mitra wajib diisi.',
            'alamat_mitra.required'  => 'Alamat mitra wajib diisi.',
            'transkrip_nilai.required' => 'Transkrip nilai wajib diunggah.',
            'proposal_kp.required'   => 'Proposal KP wajib diunggah.',
        ];
    }
}
