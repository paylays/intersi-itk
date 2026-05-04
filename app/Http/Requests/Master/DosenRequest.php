<?php

namespace App\Http\Requests\Master;

use Illuminate\Foundation\Http\FormRequest;

class DosenRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Atur sesuai kebutuhan otorisasi
    }

    public function rules(): array
    {
        $dosen = $this->route('dosen'); 
        $dosenId = $dosen ? $dosen->id : null;
        $userId = $dosen ? $dosen->user_id : null;

        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'prodi' => ['nullable', 'string', 'max:255'],
            'asal_instansi' => ['nullable', 'string', 'max:255'],
            'jabatan_akademik' => ['nullable', 'string', 'max:100'],
            'roles' => ['nullable', 'array'],
            'roles.*' => ['string', 'exists:roles,name'], 
        ];

        if ($this->isMethod('post')) {
            $rules['email'] = ['required', 'email', 'unique:users,email'];
            $rules['nip'] = ['required', 'string', 'max:50', 'unique:dosens,nip'];
        } else {
            $rules['email'] = ['required', 'email', 'unique:users,email,' . $userId];
            $rules['nip'] = ['required', 'string', 'max:50', 'unique:dosens,nip,' . $dosenId];
        }

        return $rules;
    }
}
