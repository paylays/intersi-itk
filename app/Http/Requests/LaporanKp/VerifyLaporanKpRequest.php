<?php

namespace App\Http\Requests\LaporanKp;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class VerifyLaporanKpRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user    = Auth::user();
        $laporan = $this->route('laporan');

        if ($user->hasRole('koorpro')) {
            return true;
        }

        if ($user->hasRole('dosen')) {
            return $user->dosen && $laporan->kpCase->dosen_id === $user->dosen->id;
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
