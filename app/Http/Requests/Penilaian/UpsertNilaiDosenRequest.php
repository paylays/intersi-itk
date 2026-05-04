<?php

namespace App\Http\Requests\Penilaian;

use Illuminate\Foundation\Http\FormRequest;

class UpsertNilaiDosenRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'nilai_laporan_kp'  => ['required', 'integer', 'min:0', 'max:100'],
            'nilai_poster'      => ['required', 'integer', 'min:0', 'max:100'],
            'nilai_presentasi'  => ['required', 'integer', 'min:0', 'max:100'],
        ];
    }

    public function messages(): array
    {
        return [
            'nilai_laporan_kp.required'  => 'Nilai laporan KP wajib diisi.',
            'nilai_laporan_kp.integer'   => 'Nilai laporan KP harus berupa angka.',
            'nilai_laporan_kp.min'       => 'Nilai laporan KP minimal 0.',
            'nilai_laporan_kp.max'       => 'Nilai laporan KP maksimal 100.',
            'nilai_poster.required'      => 'Nilai poster wajib diisi.',
            'nilai_poster.integer'       => 'Nilai poster harus berupa angka.',
            'nilai_poster.min'           => 'Nilai poster minimal 0.',
            'nilai_poster.max'           => 'Nilai poster maksimal 100.',
            'nilai_presentasi.required'  => 'Nilai presentasi wajib diisi.',
            'nilai_presentasi.integer'   => 'Nilai presentasi harus berupa angka.',
            'nilai_presentasi.min'       => 'Nilai presentasi minimal 0.',
            'nilai_presentasi.max'       => 'Nilai presentasi maksimal 100.',
        ];
    }
}
