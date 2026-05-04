<?php

namespace App\Services\Pdf;

use App\Models\KpCase;
use App\Models\Mahasiswa;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Exception;
use Illuminate\Support\Facades\Storage;

class FormKp001PdfService
{
    public function stream(Mahasiswa $mahasiswa, array $overrides = [])
    {
        [$data, $filename] = $this->buildPdfData($mahasiswa, null, $overrides);

        return Pdf::loadView('pdf.form_kp001', $data)
            ->setPaper('a4', 'portrait')
            ->stream($filename);
    }

    public function generateAndStore(KpCase $kpCase, array $overrides = []): ?string
    {
        if (is_null($kpCase->dosen_id)) {
            return null;
        }

        $mahasiswa = $kpCase->mahasiswa()->with('user')->first();
        if (!$mahasiswa) return null;

        [$data, $filename] = $this->buildPdfData($mahasiswa, $kpCase, $overrides);

        $pdfContent = Pdf::loadView('pdf.form_kp001', $data)
            ->setPaper('a4', 'portrait')
            ->output();

        $path = 'surat-permohonan-kp/form-kp001/' . $filename;
        Storage::disk('public')->put($path, $pdfContent);

        return $path;
    }

    private function buildPdfData(Mahasiswa $mahasiswa, ?KpCase $kpCase = null, array $overrides = []): array
    {
        if (!$kpCase) {
            $kpCase = KpCase::with([
                'mahasiswa.user',
                'dosen.user',
                'periode',
                'pendaftaranKp',
                'pengajuanMitraAktif',
            ])->where('mahasiswa_id', $mahasiswa->id)->latest()->firstOrFail();
        } else {
            $kpCase->loadMissing([
                'mahasiswa.user',
                'dosen.user',
                'periode',
                'pendaftaranKp',
                'pengajuanMitraAktif',
            ]);
        }

        if (is_null($kpCase->dosen_id)) {
            throw new Exception('Lembar Permohonan KP belum dapat diterbitkan. Anda belum memiliki Dosen Pembimbing.');
        }

        $periodeText = $kpCase->periode
            ? ($kpCase->periode->nama_periode ?? ($kpCase->periode->tahun_akademik . ' ' . $kpCase->periode->semester->value))
            : '-';

        Carbon::setLocale('id');

        $tanggalPublikasi = $kpCase->published_at
            ? Carbon::parse($kpCase->published_at)->translatedFormat('d F Y')
            : Carbon::now()->translatedFormat('d F Y');

        $pengajuanMitraAktif = $kpCase->pengajuanMitraAktif;

        $data = [
            'mahasiswa'         => $kpCase->mahasiswa,
            'nama_mahasiswa'    => $kpCase->mahasiswa->nama ?? $kpCase->mahasiswa->user?->name ?? '-',
            'nim_mahasiswa'     => $kpCase->mahasiswa->nim ?? '-',
            'pendaftaran'       => $kpCase->pendaftaranKp,
            'periode_kp_text'   => $periodeText,
            'nama_dosen'        => $kpCase->dosen->nama ?? $kpCase->dosen->user?->name ?? '-',
            'nip_dosen'         => $kpCase->dosen->nip ?? '-',
            'ttd_dosen'         => $kpCase->dosen->user?->signature ?? null,
            'ttd_mahasiswa'     => $kpCase->mahasiswa->user?->signature ?? null,
            'tanggal_publikasi' => $tanggalPublikasi,
            'mitra_kp'          => $overrides['mitra_kp']     ?? $pengajuanMitraAktif?->nama_mitra    ?? '-',
            'alamat_mitra'      => $overrides['alamat_mitra'] ?? $pengajuanMitraAktif?->alamat_mitra  ?? '-',
            'jenis_bidang'      => $overrides['jenis_bidang'] ?? $kpCase->pendaftaranKp?->jenis_bidang ?? '-',
        ];

        $filename = 'Form_KP001_' . str_replace(' ', '_', $data['nama_mahasiswa']) . '_' . time() . '.pdf';

        return [$data, $filename];
    }
}
