<?php

namespace App\Services\Pdf;

use App\Models\LaporanKp;
use App\Models\ProposalKp;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Exception;

class LembarPengesahanLaporanPdfService
{
    public function generatePdf(LaporanKp $laporan, ?User $viewer = null)
    {
        $this->validateLaporanForPdf($laporan, $viewer);

        $pdfData = $this->preparePdfData($laporan);

        $pdf = Pdf::loadView('pdf.lembar_pengesahan_laporan', $pdfData)
            ->setPaper('A4', 'portrait');

        $filename = "Lembar_Pengesahan_Laporan_{$pdfData['mahasiswa']->nim}.pdf";

        return $pdf->stream($filename);
    }

    private function validateLaporanForPdf(LaporanKp $laporan, ?User $viewer = null): void
    {
        if ($viewer?->isKoorpro()) {
            if (!$laporan->isApprovedByDosen()) {
                throw new Exception('Laporan belum disetujui oleh Dosen Pembimbing.');
            }
            return;
        }

        if ($viewer?->isDosen()) {
            return;
        }

        if (!$laporan->isFullyApproved()) {
            throw new Exception('Lembar pengesahan belum tersedia. Laporan harus disetujui Dosen dan Koorpro.');
        }
    }

    private function preparePdfData(LaporanKp $laporan): array
    {
        $kpCase = $laporan->kpCase()->with([
            'mahasiswa.user',
            'dosen.user',
            'periode',
            'finalPengajuanMitra',
        ])->firstOrFail();

        $koorproUser = User::role('koorpro')
            ->whereHas('dosen')
            ->first();

        $ttdDosen   = $laporan->isApprovedByDosen()   ? ($kpCase->dosen->user->signature ?? null) : null;
        $ttdKoorpro = $laporan->isApprovedByKoorpro() ? ($koorproUser?->signature ?? null) : null;

        $activeProposal = ProposalKp::with('pengajuanMitraKp')
            ->where('kp_case_id', $kpCase->id)
            ->where('is_active', true)
            ->first();

        $namaMitra = $activeProposal?->pengajuanMitraKp?->nama_mitra
            ?? $kpCase->finalPengajuanMitra?->nama_mitra
            ?? '-';

        return [
            'laporan'      => $laporan,
            'mahasiswa'    => $kpCase->mahasiswa,
            'periode'      => $kpCase->periode,
            'nama_mitra'   => $namaMitra,
            'nama_dosen'   => $kpCase->dosen->user->name,
            'nip_dosen'    => $kpCase->dosen->nip ?? '-',
            'ttd_dosen'    => $ttdDosen,
            'nama_koorpro' => $koorproUser?->name,
            'nip_koorpro'  => $koorproUser?->dosen?->nip ?? '-',
            'ttd_koorpro'  => $ttdKoorpro,
        ];
    }
}
