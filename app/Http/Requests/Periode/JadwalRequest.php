<?php

namespace App\Http\Requests\Periode;

use Illuminate\Foundation\Http\FormRequest;

class JadwalRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'tgl_buka' => 'required_if:status_jadwal,aktif|nullable|date',
            'tgl_tutup' => 'required_if:status_jadwal,aktif|nullable|date|after_or_equal:tgl_buka',
            'status_jadwal' => 'required|in:aktif,nonaktif',
        ];
    }

    public function messages(): array
    {
        return [
            'tgl_buka.required_if' => 'Tanggal buka wajib diisi jika status jadwal Aktif.',
            'tgl_tutup.required_if' => 'Tanggal tutup wajib diisi jika status jadwal Aktif.',
            'tgl_tutup.after_or_equal' => 'Tanggal tutup tidak boleh mendahului tanggal buka.',
        ];
    }
}
