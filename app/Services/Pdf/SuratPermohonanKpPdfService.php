<?php

namespace App\Services\Pdf;

use App\Models\SuratPermohonanKp;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;
use Exception;

class SuratPermohonanKpPdfService
{
    /**
     * Generate PDF Surat Permohonan KP dan simpan path-nya.
     * Data mitra diambil dari relasi pengajuanMitraKp.
     */
    public function generateAndStore(SuratPermohonanKp $surat, string $nomorSurat): void
    {
        if (!$surat->isDiterima()) {
            throw new Exception('Hanya pengajuan dengan status DITERIMA yang dapat dibuatkan surat.');
        }

        $surat->update(['nomor_surat' => $nomorSurat]);

        $kpCase = $surat->kpCase;
        $kpCase->loadMissing([
            'mahasiswa.user',
            'dosen.user',
            'periode',
        ]);

        // Muat relasi mitra dari surat
        $surat->loadMissing('pengajuanMitraKp');

        $mahasiswa = $kpCase->mahasiswa;

        Carbon::setLocale('id');
        $tanggalPublikasi = Carbon::parse($surat->updated_at)->translatedFormat('d F Y');

        $data = [
            'mahasiswa'               => $mahasiswa,
            'nama_mahasiswa'          => $mahasiswa->nama ?? $mahasiswa->user?->name ?? '-',
            'nim_mahasiswa'           => $mahasiswa->nim ?? '-',
            'email_mahasiswa'         => $mahasiswa->user?->email ?? '-',
            'nomor_telepon_mahasiswa' => $mahasiswa->nomor_telepon ?? '-',
            'kpCase'                  => $kpCase,
            'surat'                   => $surat,
            'nomor_surat'             => $nomorSurat,
            'tanggal_publikasi'       => $tanggalPublikasi,
            // Data mitra dari relasi
            'nama_mitra'              => $surat->pengajuanMitraKp?->nama_mitra ?? '-',
            'alamat_mitra'            => $surat->pengajuanMitraKp?->alamat_mitra ?? '-',
        ];

        $filename = 'Surat_Permohonan_KP_' . str_replace(' ', '_', $data['nama_mahasiswa']) . '_' . time() . '.pdf';

        $pdfContent = Pdf::loadView('pdf.surat_permohonan_kp', $data)
            ->setPaper('a4', 'portrait')
            ->output();

        $path = 'surat-permohonan-kp/generated/' . $filename;
        Storage::disk('public')->put($path, $pdfContent);

        $surat->update(['surat_permohonan_kp_path' => $path]);
    }
}
