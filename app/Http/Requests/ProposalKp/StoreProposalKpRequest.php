<?php

namespace App\Http\Requests\ProposalKp;

use Illuminate\Foundation\Http\FormRequest;

class StoreProposalKpRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->hasRole('mahasiswa');
    }

    public function rules(): array
    {
        return [
            'file_proposal' => 'required|file|mimes:pdf|max:5120',
            'nama_mitra'    => 'nullable|string|max:255',
            'alamat_mitra'  => 'nullable|string',
        ];
    }

    public function messages(): array
    {
        return [
            'file_proposal.required' => 'File proposal wajib diunggah.',
            'file_proposal.mimes'    => 'File proposal harus berformat PDF.',
            'file_proposal.max'      => 'Ukuran file proposal maksimal 5MB.',
            'nama_mitra.required'    => 'Nama mitra wajib diisi.',
            'alamat_mitra.required'  => 'Alamat mitra wajib diisi.',
        ];
    }
}
