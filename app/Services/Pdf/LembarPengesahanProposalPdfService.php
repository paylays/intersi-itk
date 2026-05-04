<?php

namespace App\Services\Pdf;

use App\Models\ProposalKp;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Exception;

class LembarPengesahanProposalPdfService
{
    public function generatePdf(ProposalKp $proposal, ?User $viewer = null)
    {
        $this->validateProposalForPdf($proposal, $viewer);

        $pdfData = $this->preparePdfData($proposal);

        $pdf = Pdf::loadView('pdf.lembar_pengesahan_proposal', $pdfData)
            ->setPaper('A4', 'portrait');

        $filename = "Lembar_Pengesahan_Proposal_{$pdfData['mahasiswa']->nim}.pdf";

        return $pdf->stream($filename);
    }

    private function validateProposalForPdf(ProposalKp $proposal, ?User $viewer = null): void
    {
        if (!$proposal->is_active) {
            throw new Exception('Lembar pengesahan hanya tersedia untuk proposal versi terbaru (aktif).');
        }

        if ($viewer?->isKoorpro()) {
            if (!$proposal->isApprovedByDosen()) {
                throw new Exception('Proposal belum disetujui oleh Dosen Pembimbing.');
            }
            return;
        }

        if ($viewer?->isDosen()) {
            return;
        }

        if (!$proposal->isFullyApproved()) {
            throw new Exception('Lembar pengesahan belum tersedia. Proposal harus disetujui Dosen dan Koorpro.');
        }
    }

    private function preparePdfData(ProposalKp $proposal): array
    {
        $kpCase = $proposal->kpCase()->with([
            'mahasiswa.user',
            'dosen.user',
            'periode',
        ])->firstOrFail();

        $proposal->loadMissing('pengajuanMitraKp');

        $koorproUser = User::role('koorpro')
            ->whereHas('dosen')
            ->first();

        $ttdDosen   = $proposal->isApprovedByDosen()   ? ($kpCase->dosen->user->signature ?? null) : null;
        $ttdKoorpro = $proposal->isApprovedByKoorpro() ? ($koorproUser?->signature ?? null) : null;

        $namaMitra = $proposal->pengajuanMitraKp?->nama_mitra ?? '-';

        return [
            'proposal'     => $proposal,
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
