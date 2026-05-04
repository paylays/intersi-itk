<?php

namespace App\Http\Requests\Penilaian;

use Illuminate\Foundation\Http\FormRequest;

class UpsertNilaiPembimbingLapanganRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nilai_laporan_kp' => ['required', 'numeric', 'min:0', 'max:100'],
            'nilai_kinerja'    => ['required', 'numeric', 'min:0', 'max:100'],
        ];
    }

    public function messages(): array
    {
        return [
            'nilai_laporan_kp.required' => 'Nilai laporan KP wajib diisi.',
            'nilai_laporan_kp.numeric' => 'Nilai laporan KP harus berupa angka.',
            'nilai_laporan_kp.min'     => 'Nilai laporan KP minimal 0.',
            'nilai_laporan_kp.max'     => 'Nilai laporan KP maksimal 100.',

            'nilai_kinerja.required' => 'Nilai kinerja wajib diisi.',
            'nilai_kinerja.numeric'  => 'Nilai kinerja harus berupa angka.',
            'nilai_kinerja.min'      => 'Nilai kinerja minimal 0.',
            'nilai_kinerja.max'      => 'Nilai kinerja maksimal 100.',
        ];
    }
}
