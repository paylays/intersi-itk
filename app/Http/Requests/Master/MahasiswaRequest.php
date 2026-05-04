<?php

namespace App\Http\Requests\Master;

use Illuminate\Foundation\Http\FormRequest;

class MahasiswaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $mahasiswa = $this->route('mahasiswa'); 
        $mahasiswaId = $mahasiswa ? $mahasiswa->id : null;
        $userId = $mahasiswa ? $mahasiswa->user_id : null;

        $rules = [
            'nama' => ['required', 'string', 'max:255'],
            'nomor_telepon' => ['nullable', 'string', 'max:20'],
        ];

        if ($this->isMethod('post')) {
            $rules['email'] = ['required', 'email', 'unique:users,email'];
            $rules['nim'] = ['required', 'string', 'max:50', 'unique:mahasiswas,nim'];
        } else {
            $rules['email'] = ['required', 'email', 'unique:users,email,' . $userId];
            $rules['nim'] = ['required', 'string', 'max:50', 'unique:mahasiswas,nim,' . $mahasiswaId];
        }

        return $rules;
    }
}
