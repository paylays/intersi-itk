<?php

namespace App\Services\Pdf;

use App\Models\KpCase;
use App\Models\Mahasiswa;
use Barryvdh\DomPDF\Facade\Pdf;

class FormKp007PdfService
{
    /**
     * Stream Form KP-007 langsung ke browser (preview/download).
     */
    public function stream(Mahasiswa $mahasiswa)
    {
        [$data, $filename] = $this->buildPdfData($mahasiswa);

        return Pdf::loadView('pdf.form_kp007', $data)
            ->setPaper('a4', 'portrait')
            ->stream($filename);
    }

    /**
     * Build data array untuk view PDF Form KP-007.
     * Hanya mengirim 3 data: nama_mahasiswa, nim_mahasiswa, ttd_mahasiswa.
     */
    private function buildPdfData(Mahasiswa $mahasiswa, ?KpCase $kpCase = null): array
    {
        if (! $kpCase) {
            $kpCase = KpCase::with([
                'mahasiswa.user',
            ])->where('mahasiswa_id', $mahasiswa->id)->latest()->first();
        } else {
            $kpCase->loadMissing([
                'mahasiswa.user',
            ]);
        }

        $data = [
            'nama_mahasiswa' => $kpCase?->mahasiswa?->nama ?? $mahasiswa->nama ?? $mahasiswa->user?->name ?? '-',
            'nim_mahasiswa' => $kpCase?->mahasiswa?->nim ?? $mahasiswa->nim ?? '-',
            'ttd_mahasiswa' => $kpCase?->mahasiswa?->user?->signature ?? $mahasiswa->user?->signature ?? null,
        ];

        $filename = 'Form_KP007_'.str_replace(' ', '_', $data['nama_mahasiswa']).'_'.time().'.pdf';

        return [$data, $filename];
    }
}
