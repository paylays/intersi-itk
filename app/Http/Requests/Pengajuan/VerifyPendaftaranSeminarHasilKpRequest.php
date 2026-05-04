<?php

namespace App\Http\Requests\Pengajuan;

use App\Enums\StatusPendaftaranSeminarHasilKp;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class VerifyPendaftaranSeminarHasilKpRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'status' => [
                'required',
                Rule::in([
                    StatusPendaftaranSeminarHasilKp::LOLOS_VERIFIKASI->value,
                    StatusPendaftaranSeminarHasilKp::GAGAL_VERIFIKASI->value,
                ]),
            ],
            'catatan_penolakan' => 'required_if:status,' . StatusPendaftaranSeminarHasilKp::GAGAL_VERIFIKASI->value . '|nullable|string',
        ];
    }

    public function messages(): array
    {
        return [
            'status.required' => 'Status verifikasi wajib dipilih.',
            'status.in' => 'Status verifikasi tidak valid.',
            'catatan_penolakan.required_if' => 'Catatan penolakan wajib diisi saat menolak pendaftaran.',
        ];
    }
}
