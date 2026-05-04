<?php

namespace App\Http\Requests\SumberDaya;

use App\Enums\StatusPanduanKp;
use Illuminate\Foundation\Http\FormRequest;

class PanduanKpRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $panduan = $this->route('panduanKp');
        $panduanId = $panduan?->id;

        return [
            'judul' => [
                'required',
                'string',
                'max:255',
                'unique:panduan_kps,judul,' . $panduanId,
            ],
            'status' => ['required', 'in:' . implode(',', StatusPanduanKp::values())],
            'file' => [
                $this->isMethod('post') ? 'required' : 'nullable',
                'file',
                'mimes:pdf,doc,docx',
                'max:10240',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'judul.required' => 'Judul panduan wajib diisi.',
            'judul.unique' => 'Judul panduan sudah digunakan.',
            'status.required' => 'Status panduan wajib dipilih.',
            'file.required' => 'File panduan wajib diunggah.',
            'file.mimes' => 'Lampiran harus berupa file PDF, DOC, atau DOCX.',
            'file.max' => 'Ukuran lampiran maksimal 10MB.',
        ];
    }
}
