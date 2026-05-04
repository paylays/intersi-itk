<?php

namespace App\Services\Pdf;

use App\Models\KpCase;
use App\Models\Mahasiswa;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Exception;
use Illuminate\Support\Facades\Storage;

class FormKp004PdfService
{
    /**
     * Stream Form KP-004 langsung ke browser (preview/download).
     */
    public function stream(Mahasiswa $mahasiswa)
    {
        [$data, $filename] = $this->buildPdfData($mahasiswa);

        return Pdf::loadView('pdf.form_kp004', $data)
            ->setPaper('a4', 'portrait')
            ->stream($filename);
    }

    /**
     * Generate Form KP-004, simpan ke storage, dan kembalikan path-nya.
     * Dipanggil saat mahasiswa submit PendaftaranSeminarHasilKp.
     */
    public function generateAndStore(KpCase $kpCase): ?string
    {
        if (is_null($kpCase->dosen_id)) {
            return null;
        }

        $mahasiswa = $kpCase->mahasiswa()->with('user')->first();
        if (!$mahasiswa) return null;

        [$data, $filename] = $this->buildPdfData($mahasiswa, $kpCase);

        $pdfContent = Pdf::loadView('pdf.form_kp004', $data)
            ->setPaper('a4', 'portrait')
            ->output();

        $path = 'pendaftaran-seminar-hasil-kp/form-kp004/' . $filename;
        Storage::disk('public')->put($path, $pdfContent);

        return $path;
    }

    /**
     * Build data array untuk view PDF Form KP-004.
     */
    private function buildPdfData(Mahasiswa $mahasiswa, ?KpCase $kpCase = null): array
    {
        if (!$kpCase) {
            $kpCase = KpCase::with([
                'mahasiswa.user',
                'dosen.user',
                'periode',
                'laporanKp',
                'finalPengajuanMitra',
            ])->where('mahasiswa_id', $mahasiswa->id)->latest()->firstOrFail();
        } else {
            $kpCase->loadMissing([
                'mahasiswa.user',
                'dosen.user',
                'periode',
                'laporanKp',
                'finalPengajuanMitra',
            ]);
        }

        $laporanKp = $kpCase->laporanKp;

        if (!$laporanKp || !$laporanKp->isFullyApproved()) {
            throw new Exception('Form KP-004 belum dapat diterbitkan. Laporan KP belum mendapat persetujuan penuh.');
        }

        $periodeText = $kpCase->periode
            ? ($kpCase->periode->nama_periode ?? ($kpCase->periode->tahun_akademik . ' ' . $kpCase->periode->semester->value))
            : '-';

        Carbon::setLocale('id');

        $tanggalPublikasi = $laporanKp->updated_at
            ? Carbon::parse($laporanKp->updated_at)->translatedFormat('d F Y')
            : Carbon::now()->translatedFormat('d F Y');

        $data = [
            'mahasiswa'             => $kpCase->mahasiswa,
            'nama_mahasiswa'        => $kpCase->mahasiswa->nama ?? $kpCase->mahasiswa->user?->name ?? '-',
            'nim_mahasiswa'         => $kpCase->mahasiswa->nim ?? '-',
            'periode_kp_text'       => $periodeText,
            'periode'               => $kpCase->periode,
            'nama_dosen'            => $kpCase->dosen?->nama ?? $kpCase->dosen?->user?->name ?? '-',
            'nip_dosen'             => $kpCase->dosen?->nip ?? '-',
            'ttd_dosen'             => $kpCase->dosen?->user?->signature ?? null,
            'ttd_mahasiswa'         => $kpCase->mahasiswa->user?->signature ?? null,
            'tanggal_publikasi'     => $tanggalPublikasi,
            'mitra_kp'              => $kpCase->finalPengajuanMitra?->nama_mitra ?? $kpCase->mitra_final ?? '-',
            'alamat_mitra'          => $kpCase->finalPengajuanMitra?->alamat_mitra ?? '-',
            'laporan_kp'            => $laporanKp,
        ];

        $filename = 'Form_KP004_' . str_replace(' ', '_', $data['nama_mahasiswa']) . '_' . time() . '.pdf';

        return [$data, $filename];
    }
}
