<?php

namespace App\Http\Controllers;

use App\Models\Dosen;
use App\Models\Mahasiswa;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Support\Facades\Auth;

abstract class Controller extends BaseController
{
    use AuthorizesRequests;

    /**
     * Get the authenticated user's mahasiswa record, or abort.
     */
    protected function mahasiswa(): Mahasiswa
    {
        $mahasiswa = Auth::user()->mahasiswa;

        if (!$mahasiswa) {
            abort(403, 'Akses ditolak: Anda bukan mahasiswa.');
        }

        return $mahasiswa;
    }

    /**
     * Get the authenticated user's dosen record, or abort.
     */
    protected function dosen(): Dosen
    {
        $dosen = Auth::user()->dosen;

        if (!$dosen) {
            abort(403, 'Data Dosen tidak ditemukan.');
        }

        return $dosen;
    }
}
