<?php

namespace App\Http\Requests\Pengajuan;

use Illuminate\Foundation\Http\FormRequest;

class StorePendaftaranKpRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'sks_lulus'    => ['required', 'integer', 'min:0'],
            'nama_mitra'   => ['required', 'string', 'max:255'],
            'alamat_mitra' => ['required', 'string'],
            'jenis_bidang' => ['required', 'string', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'sks_lulus.required'    => 'Jumlah SKS lulus wajib diisi.',
            'sks_lulus.integer'     => 'SKS Lulus harus berupa angka.',
            'sks_lulus.min'         => 'SKS Lulus minimal 72.',
            'nama_mitra.required'   => 'Nama mitra wajib diisi.',
            'alamat_mitra.required' => 'Alamat mitra wajib diisi.',
            'jenis_bidang.required' => 'Jenis bidang wajib diisi.',
        ];
    }
}
