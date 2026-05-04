<?php

namespace App\Services\Pdf;

use App\Models\SuratPermohonanKp;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;
use Exception;

class SuratPengantarKpPdfService
{
    /**
     * Generate PDF Surat Pengantar KP dan simpan path-nya.
     */
    public function generateAndStore(SuratPermohonanKp $surat, string $nomorSuratPengantar): void
    {
        if (!$surat->isDiterima()) {
            throw new Exception('Hanya pengajuan dengan status DITERIMA yang dapat dibuatkan surat pengantar.');
        }

        $surat->loadMissing('pengajuanMitraKp');

        if (!$surat->is_pengantar_requested) {
            throw new Exception('Surat Pengantar belum diajukan oleh mahasiswa.');
        }

        $surat->update(['nomor_surat_pengantar' => $nomorSuratPengantar]);

        $kpCase = $surat->kpCase;
        $kpCase->loadMissing([
            'mahasiswa.user',
            'dosen.user',
            'periode',
        ]);

        $mahasiswa = $kpCase->mahasiswa;

        Carbon::setLocale('id');
        $tanggalPublikasiPengantar   = Carbon::now()->translatedFormat('d F Y');
        $tanggalPublikasiPermohonan  = Carbon::parse($surat->updated_at)->translatedFormat('d F Y');

        $data = [
            'mahasiswa'                    => $mahasiswa,
            'nama_mahasiswa'               => $mahasiswa->nama ?? $mahasiswa->user?->name ?? '-',
            'nim_mahasiswa'                => $mahasiswa->nim ?? '-',
            'email_mahasiswa'              => $mahasiswa->user?->email ?? '-',
            'nomor_telepon_mahasiswa'      => $mahasiswa->nomor_telepon ?? '-',
            'kpCase'                       => $kpCase,
            'surat'                        => $surat,
            'nomor_surat_pengantar_kp'     => $nomorSuratPengantar,
            'nomor_surat'                  => $surat->nomor_surat ?? '-',
            'tanggal_publikasi_pengantar'  => $tanggalPublikasiPengantar,
            'tanggal_publikasi_permohonan' => $tanggalPublikasiPermohonan,
            // Data mitra dari relasi
            'nama_mitra'                   => $surat->pengajuanMitraKp?->nama_mitra ?? '-',
            'alamat_mitra'                 => $surat->pengajuanMitraKp?->alamat_mitra ?? '-',
        ];

        $filename = 'Surat_Pengantar_KP_' . str_replace(' ', '_', $data['nama_mahasiswa']) . '_' . time() . '.pdf';

        $pdfContent = Pdf::loadView('pdf.surat_pengantar_kp', $data)
            ->setPaper('a4', 'portrait')
            ->output();

        $path = 'surat-pengantar-kp/generated/' . $filename;
        Storage::disk('public')->put($path, $pdfContent);

        $surat->update(['surat_pengantar_kp_path' => $path]);
    }
}
