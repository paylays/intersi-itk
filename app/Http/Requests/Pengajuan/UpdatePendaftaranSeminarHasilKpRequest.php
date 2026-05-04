<?php

namespace App\Http\Requests\Pengajuan;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePendaftaranSeminarHasilKpRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'judul_kp'              => ['required', 'string', 'max:255'],
            'nilai_laporan_kp'      => ['nullable', 'numeric', 'min:0', 'max:100'],
            'nilai_kinerja'         => ['nullable', 'numeric', 'min:0', 'max:100'],
            'file_laporan_kp'       => ['nullable', 'file', 'mimes:pdf', 'max:10240'],
            'form_kp002'            => ['nullable', 'file', 'mimes:pdf', 'max:5120'],
            'form_kp003'            => ['nullable', 'file', 'mimes:pdf', 'max:5120'],
            'form_kp004'            => ['nullable', 'file', 'mimes:pdf', 'max:5120'],
            'form_kp007'            => ['nullable', 'file', 'mimes:pdf', 'max:5120'],
            'surat_selesai_kp'      => ['nullable', 'file', 'mimes:pdf', 'max:5120'],
            'sertifikat_selesai_kp' => ['nullable', 'file', 'mimes:pdf', 'max:5120'],
            'surat_publikasi'       => ['nullable', 'file', 'mimes:pdf', 'max:5120'],
            'surat_orisinalitas'    => ['nullable', 'file', 'mimes:pdf', 'max:5120'],
        ];
    }

    public function messages(): array
    {
        return [
            'judul_kp.required'           => 'Judul KP wajib diisi.',
            'nilai_laporan_kp.numeric'    => 'Nilai laporan KP harus berupa angka.',
            'nilai_laporan_kp.min'        => 'Nilai laporan KP minimal 0.',
            'nilai_laporan_kp.max'        => 'Nilai laporan KP maksimal 100.',
            'nilai_kinerja.numeric'       => 'Nilai kinerja harus berupa angka.',
            'nilai_kinerja.min'           => 'Nilai kinerja minimal 0.',
            'nilai_kinerja.max'           => 'Nilai kinerja maksimal 100.',
            'file_laporan_kp.mimes'       => 'File laporan KP harus berformat PDF.',
            'form_kp002.mimes'            => 'Form KP-002 harus berformat PDF.',
            'form_kp003.mimes'            => 'Form KP-003 harus berformat PDF.',
            'form_kp004.mimes'            => 'Form KP-004 harus berformat PDF.',
            'form_kp007.mimes'            => 'Form KP-007 harus berformat PDF.',
            'surat_selesai_kp.mimes'      => 'Surat selesai KP harus berformat PDF.',
            'sertifikat_selesai_kp.mimes' => 'Sertifikat selesai KP harus berformat PDF.',
            'surat_publikasi.mimes'       => 'Surat publikasi harus berformat PDF.',
            'surat_orisinalitas.mimes'    => 'Surat orisinalitas harus berformat PDF.',
        ];
    }
}
