<?php

namespace App\Http\Controllers\Pdf;

use App\Http\Controllers\Controller;
use App\Models\KpCase;
use App\Services\Pdf\FormKp003PdfService;
use Exception;

class FormKp003PdfController extends Controller
{
    public function __construct(
        protected FormKp003PdfService $formKp003Service
    ) {}

    public function view()
    {
        $mahasiswa = $this->mahasiswa();

        try {
            $kpCase = KpCase::with([
                'mahasiswa.user',
                'dosen.user',
                'periode',
                'finalPengajuanMitra',
                'penilaianPembimbingLapangan',
            ])
            ->where('mahasiswa_id', $mahasiswa->id)
            ->latest()
            ->firstOrFail();

            $penilaian = $kpCase->penilaianPembimbingLapangan;

            if (!$penilaian) {
                return back()->with('error', 'Silakan isi data pembimbing lapangan terlebih dahulu sebelum melihat Form KP-003.');
            }

            return $this->formKp003Service->stream($kpCase, $penilaian);

        } catch (Exception $e) {
            return back()->with('error', 'Gagal memuat Form KP-003: ' . $e->getMessage());
        }
    }
}
