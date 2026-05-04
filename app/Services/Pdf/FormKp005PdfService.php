<?php

namespace App\Services\Pdf;

use App\Models\KpCase;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Exception;

class FormKp005PdfService
{
    /**
     * Stream Form KP-005 langsung ke browser (preview/download).
     */
    public function stream(KpCase $kpCase)
    {
        [$data, $filename] = $this->buildPdfData($kpCase);

        return Pdf::loadView('pdf.form_kp005', $data)
            ->setPaper('a4', 'portrait')
            ->stream($filename);
    }

    /**
     * Format nilai menjadi 2 angka desimal.
     */
    private function formatNilai($nilai): string
    {
        if ($nilai === null || $nilai === '') {
            return '-';
        }

        return number_format((float) $nilai, 2, '.', '');
    }

    /**
     * Build data array untuk view PDF Form KP-005.
     */
    private function buildPdfData(KpCase $kpCase): array
    {
        $kpCase->loadMissing([
            'mahasiswa.user',
            'dosen.user',
            'periode',
            'finalPengajuanMitra',
            'penilaianDosen',
        ]);

        $penilaianDosen = $kpCase->penilaianDosen;

        if (!$penilaianDosen || !$penilaianDosen->isComplete()) {
            throw new Exception('Form KP-005 belum dapat dipreview. Silakan lengkapi dan simpan seluruh nilai dosen terlebih dahulu.');
        }

        Carbon::setLocale('id');

        $tanggalPublikasi = $penilaianDosen->updated_at
            ? Carbon::parse($penilaianDosen->updated_at)->translatedFormat('d F Y')
            : Carbon::now()->translatedFormat('d F Y');

        $data = [
            'nama_mahasiswa' => $kpCase->mahasiswa->nama ?? $kpCase->mahasiswa->user?->name ?? '-',
            'nim_mahasiswa' => $kpCase->mahasiswa->nim ?? '-',
            'mitra_kp' => $kpCase->finalPengajuanMitra?->nama_mitra ?? $kpCase->mitra_final ?? '-',
            'periode' => $kpCase->periode,
            'nilai_laporan_kp' => $this->formatNilai($penilaianDosen->nilai_laporan_kp),
            'nilai_poster' => $this->formatNilai($penilaianDosen->nilai_poster),
            'nilai_presentasi' => $this->formatNilai($penilaianDosen->nilai_presentasi),
            'nilai_akhir_dosen' => $this->formatNilai($penilaianDosen->nilai_akhir_dosen),
            'tanggal_publikasi' => $tanggalPublikasi,
            'ttd_dosen' => $kpCase->dosen?->user?->signature ?? null,
            'nama_dosen' => $kpCase->dosen?->nama_dosen ?? $kpCase->dosen?->user?->name ?? '-',
            'nama_dose' => $kpCase->dosen?->nama_dosen ?? $kpCase->dosen?->user?->name ?? '-',
            'nip_dosen' => $kpCase->dosen?->nip ?? '-',
        ];

        $filename = 'Form_KP005_' . str_replace(' ', '_', $data['nama_mahasiswa']) . '_' . time() . '.pdf';

        return [$data, $filename];
    }
}
