<?php

namespace App\Services\Pdf;

use App\Enums\StatusPeriode;
use App\Models\KpCase;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Exception;

class FormKp006PdfService
{
    /**
     * Stream Form KP-006 langsung ke browser (preview/download).
     */
    public function stream(KpCase $kpCase)
    {
        [$data, $filename] = $this->buildPdfData($kpCase);

        return Pdf::loadView('pdf.form_kp006', $data)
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
     * Build data array untuk view PDF Form KP-006.
     */
    private function buildPdfData(KpCase $kpCase): array
    {
        $kpCase->loadMissing([
            'mahasiswa.user',
            'dosen.user',
            'periode.jadwalKps',
            'finalPengajuanMitra',
            'penilaianDosen',
            'penilaianPembimbingLapangan',
            'pendaftaranSeminarHasilKp',
        ]);

        if (!$kpCase->isFinalized()) {
            throw new Exception('Form KP-006 belum tersedia. Nilai KP harus difinalisasi terlebih dahulu.');
        }

        $penilaianDosen = $kpCase->penilaianDosen;
        $penilaianPembimbingLapangan = $kpCase->penilaianPembimbingLapangan;

        if (!$penilaianDosen || !$penilaianDosen->isComplete()) {
            throw new Exception('Form KP-006 belum dapat dipreview. Nilai dosen belum lengkap.');
        }

        if (!$penilaianPembimbingLapangan || !$penilaianPembimbingLapangan->isComplete()) {
            throw new Exception('Form KP-006 belum dapat dipreview. Nilai pembimbing lapangan belum lengkap.');
        }

        $pendaftaran = $kpCase->pendaftaranSeminarHasilKp;

        if (!$pendaftaran) {
            throw new Exception('Data pendaftaran seminar hasil KP tidak ditemukan.');
        }

        Carbon::setLocale('id');

        $jadwalSemhas = $kpCase->periode?->jadwalKps
            ?->first(function ($jadwal) {
                return $jadwal->jenis_jadwal === 'Pelaksanaan Seminar Hasil KP'
                    && $jadwal->status_jadwal === StatusPeriode::AKTIF;
            });

        if (!$jadwalSemhas || !$jadwalSemhas->tgl_buka) {
            throw new Exception('Jadwal pelaksanaan Seminar Hasil KP belum diatur.');
        }

        $tanggalSemhas = Carbon::parse($jadwalSemhas->tgl_buka);

        $tanggalPublikasiSource = $kpCase->finalized_at ?? $kpCase->updated_at;
        $tanggalPublikasi = $tanggalPublikasiSource
            ? Carbon::parse($tanggalPublikasiSource)->translatedFormat('d F Y')
            : Carbon::now()->translatedFormat('d F Y');

        $data = [
            'hari_pelaksanaan_semhas' => ucfirst($tanggalSemhas->translatedFormat('l')),
            'tanggal_pelaksanaan_semhas' => $tanggalSemhas->translatedFormat('d F Y'),
            'nama_mahasiswa' => $kpCase->mahasiswa->nama ?? $kpCase->mahasiswa->user?->name ?? '-',
            'nim_mahasiswa' => $kpCase->mahasiswa->nim ?? '-',
            'mitra_kp' => $kpCase->finalPengajuanMitra?->nama_mitra ?? $kpCase->mitra_final ?? '-',
            'periode' => $kpCase->periode,
            'judul_kp' => $pendaftaran->judul_kp ?? '-',
            'nama_dosen' => $kpCase->dosen?->nama_dosen ?? $kpCase->dosen?->user?->name ?? '-',
            'nama_pembimbing_lapangan' => $penilaianPembimbingLapangan->nama_pembimbing_lapangan ?? '-',
            'nilai_akhir_dosen' => $this->formatNilai($penilaianDosen->nilai_akhir_dosen),
            'nilai_akhir_pembimbing_lapangan' => $this->formatNilai($penilaianPembimbingLapangan->nilai_akhir_pembimbing_lapangan),
            'total_nilai' => $this->formatNilai($kpCase->nilai_akhir_kp),
            'is_lulus_kp' => $kpCase->isLulusKp(),
            'is_tidak_lulus_kp' => $kpCase->isTidakLulusKp(),
            'tanggal_publikasi' => $tanggalPublikasi,
            'ttd_dosen' => $kpCase->dosen?->user?->signature ?? null,
            'nip_dosen' => $kpCase->dosen?->nip ?? '-',
        ];

        $filename = 'Form_KP006_' . str_replace(' ', '_', $data['nama_mahasiswa']) . '_' . time() . '.pdf';

        return [$data, $filename];
    }
}
