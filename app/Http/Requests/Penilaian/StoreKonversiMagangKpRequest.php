<?php

namespace App\Http\Requests\Penilaian;

use App\Enums\StatusKp;
use Illuminate\Foundation\Http\FormRequest;

class StoreKonversiMagangKpRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nim' => ['required', 'string', 'max:30'],
            'periode_id' => ['required', 'integer', 'exists:periode_kps,id'],
            'status_kp' => [
                'required',
                'in:' . implode(',', [
                    StatusKp::LULUS_KP->value,
                    StatusKp::TIDAK_LULUS_KP->value,
                ]),
            ],
            'konversi_magang_note' => ['nullable', 'string', 'max:2000'],
        ];
    }

    public function messages(): array
    {
        return [
            'nim.required' => 'NIM wajib diisi.',
            'periode_id.required' => 'Periode wajib dipilih.',
            'periode_id.exists' => 'Periode tidak valid.',
            'status_kp.required' => 'Status hasil konversi wajib dipilih.',
            'status_kp.in' => 'Status hasil konversi tidak valid.',
            'konversi_magang_note.max' => 'Catatan maksimal 2000 karakter.',
        ];
    }
}
