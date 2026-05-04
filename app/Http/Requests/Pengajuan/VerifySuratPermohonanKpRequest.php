<?php

namespace App\Http\Requests\Pengajuan;

use App\Enums\StatusSuratPermohonanKp;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Enum;

class VerifySuratPermohonanKpRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'status' => ['required', new Enum(StatusSuratPermohonanKp::class)],
            'catatan_penolakan' => [
                'nullable',
                'required_if:status,' . StatusSuratPermohonanKp::DITOLAK->value,
                'string',
                'max:1000',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'status.required'                   => 'Status wajib dipilih.',
            'catatan_penolakan.required_if'     => 'Catatan penolakan wajib diisi jika status Ditolak.',
        ];
    }
}
