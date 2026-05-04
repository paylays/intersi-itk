<?php

namespace App\Http\Controllers\Pdf;

use App\Http\Controllers\Controller;
use App\Models\KpCase;
use App\Services\Pdf\FormKp001PdfService;
use Exception;
use Illuminate\Http\Request;

class FormKp001PdfController extends Controller
{
    public function __construct(
        protected FormKp001PdfService $formKp001Service
    ) {}

    public function view(Request $request)
    {
        $mahasiswa = $this->mahasiswa();

        try {
            $kpCase = KpCase::with([
                'proposalKp.pengajuanMitraKp',
                'pengajuanMitraAktif',
            ])
                ->where('mahasiswa_id', $mahasiswa->id)
                ->latest()
                ->first();

            $overrides = [];

            $mitraRef = $kpCase?->proposalKp?->pengajuanMitraKp
                ?? $kpCase?->pengajuanMitraAktif;

            if ($mitraRef) {
                $overrides['mitra_kp'] = $mitraRef->nama_mitra;
                $overrides['alamat_mitra'] = $mitraRef->alamat_mitra;
            }

            return $this->formKp001Service->stream($mahasiswa, $overrides);
        } catch (Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}
