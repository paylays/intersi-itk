<?php

namespace App\Http\Requests\ProposalKp;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class VerifyProposalKpRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = Auth::user();
        $proposal = $this->route('proposal');

        // Koorpro: Boleh akses semua
        if ($user->hasRole('koorpro')) {
            return true;
        }

        // Dosen: Hanya mahasiswa bimbingannya
        if ($user->hasRole('dosen')) {
            return $user->dosen && $proposal->kpCase->dosen_id === $user->dosen->id;
        }

        return false;
    }

    public function rules(): array
    {
        return [
            'status' => ['required', 'in:approved,rejected'],
        ];
    }
}
