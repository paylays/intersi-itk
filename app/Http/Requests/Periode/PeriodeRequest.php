<?php

namespace App\Http\Requests\Periode;

use Illuminate\Foundation\Http\FormRequest;
use App\Enums\StatusPeriode;
use App\Enums\Semester;

class PeriodeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $periodeId = $this->route('periode')?->id;

        return [
            'tahun_akademik' => [
                'required',
                'string',
                'regex:/^\d{4}\/\d{4}$/',
            ],
            'semester' => [
                'required',
                'in:' . implode(',', Semester::values()),
            ],
            'status_periode' => [
                'required',
                'in:' . implode(',', StatusPeriode::values()),
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'tahun_akademik.required' => 'Tahun akademik wajib diisi.',
            'tahun_akademik.regex' => 'Format tahun akademik harus YYYY/YYYY (contoh: 2024/2025).',
            'semester.required' => 'Semester wajib dipilih.',
            'semester.in' => 'Semester tidak valid.',
            'status_periode.required' => 'Status periode wajib dipilih.',
        ];
    }
}
