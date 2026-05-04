<?php

namespace App\Services\Pdf;

use App\Models\KpCase;
use App\Models\PenilaianPembimbingLapangan;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Support\Facades\Storage;

class FormKp003PdfService
{
    public function stream(KpCase $kpCase, PenilaianPembimbingLapangan $penilaian)
    {
        [$data, $filename] = $this->buildPdfData($kpCase, $penilaian);

        return Pdf::loadView('pdf.form_kp003', $data)
            ->setPaper('a4', 'portrait')
            ->stream($filename);
    }

    private function buildPdfData(KpCase $kpCase, PenilaianPembimbingLapangan $penilaian): array
    {
        if (!$kpCase) {
            $kpCase = KpCase::with([
                'mahasiswa.user',
                'periode',
                'finalPengajuanMitra',
            ])->where('id', $penilaian->kp_case_id)->firstOrFail();
        } else {
            $kpCase->loadMissing([
                'mahasiswa.user',
                'periode',
                'finalPengajuanMitra',
            ]);
        }

        Carbon::setLocale('id');
        $tanggalPublikasi = Carbon::now()->translatedFormat('d F Y');

        $data = [
            'nama_mahasiswa'  => $kpCase->mahasiswa->nama ?? $kpCase->mahasiswa->user?->name ?? '-',
            'nim_mahasiswa'   => $kpCase->mahasiswa->nim  ?? '-',
            'mitra_kp'      => $kpCase->finalPengajuanMitra?->nama_mitra ?? $kpCase->mitra_final ?? '-',  
            'periode'         => $kpCase->periode,
            'nama_pembimbing_lapangan'    => $penilaian->nama_pembimbing_lapangan,
            'nip_pembimbing_lapangan'     => $penilaian->nip_pembimbing_lapangan,
            'tanggal_publikasi' => $tanggalPublikasi,
        ];

        $filename = 'Form_KP003_' . str_replace(' ', '_', $data['nama_mahasiswa']) . '_' . time() . '.pdf';

        return [$data, $filename];
    }
}
