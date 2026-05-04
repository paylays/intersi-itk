<?php

namespace App\Services\Dokumen;

use App\Enums\StatusSuratPermohonanKp;
use App\Models\KpCase;
use App\Models\PengajuanMitraKp;
use App\Models\ProposalKp;
use App\Models\SuratPermohonanKp;
use App\Models\User;
use Exception;
use Illuminate\Support\Facades\Storage;

class ProposalKpService
{
    public function getFormData(User $user): array
    {
        $kpCase = $this->getLatestKpCase($user);
        $proposal = $this->getActiveProposal($kpCase);

        $canUploadProposal = false;
        $uploadProposalBlockReason = '';

        if (! $kpCase) {
            $uploadProposalBlockReason = 'Data Pendaftaran KP tidak ditemukan.';
        } elseif ($kpCase->isKonversiMagang()) {
            $uploadProposalBlockReason = 'Mahasiswa ini sudah dikonversi dari magang. Alur regular KP tidak dapat dilanjutkan.';
        } elseif (! $kpCase->hasDosen()) {
            $uploadProposalBlockReason = 'Anda belum memiliki Dosen Pembimbing.';
        } else {
            $activeSurat = SuratPermohonanKp::where('kp_case_id', $kpCase->id)
                ->where('is_active', true)
                ->latest()
                ->first();

            if ($activeSurat && $activeSurat->status !== StatusSuratPermohonanKp::DITERIMA) {
                $uploadProposalBlockReason =
                    'Tidak dapat mengajukan proposal baru. '
                    .'Selesaikan pengajuan Surat Permohonan KP Anda sebelumnya hingga status DITERIMA.';
            } else {
                $canUploadProposal = true;
            }
        }

        return [
            'kpCase' => $kpCase,
            'proposal' => $proposal,
            'canUploadProposal' => $canUploadProposal,
            'uploadProposalBlockReason' => $uploadProposalBlockReason,
            'dosenName' => $kpCase?->dosen?->user?->name ?? '-',
            'isProposalApproved' => $proposal?->isFullyApproved() ?? false,
            'proposalStatus' => [
                'dosen' => $proposal?->status_dosen,
                'koorpro' => $proposal?->status_koorpro,
            ],
        ];
    }

    public function uploadProposal(array $data, User $user): ProposalKp
    {
        $kpCase = $this->getLatestKpCase($user);

        if (! $kpCase) {
            throw new Exception('Data Pendaftaran KP tidak ditemukan.');
        }

        if ($kpCase->isKonversiMagang()) {
            throw new Exception('Mahasiswa sudah dikonversi dari magang. Upload proposal regular dinonaktifkan.');
        }

        if (! $kpCase->hasDosen()) {
            throw new Exception('Anda belum memiliki Dosen Pembimbing.');
        }

        $activeSurat = SuratPermohonanKp::where('kp_case_id', $kpCase->id)
            ->where('is_active', true)
            ->latest()
            ->first();

        if ($activeSurat && $activeSurat->status !== StatusSuratPermohonanKp::DITERIMA) {
            throw new Exception(
                'Tidak dapat mengajukan proposal baru. '
                .'Selesaikan pengajuan Surat Permohonan KP Anda sebelumnya hingga status DITERIMA.'
            );
        }

        if ($activeSurat) {
            PengajuanMitraKp::where('kp_case_id', $kpCase->id)
                ->where('status_penerimaan', 'accepted')
                ->update(['status_penerimaan' => 'rejected']);
        }

        if ($activeSurat) {
            SuratPermohonanKp::where('kp_case_id', $kpCase->id)
                ->update(['is_active' => false]);
        }

        return $this->storeProposalFile($data, $kpCase);
    }

    private function storeProposalFile(array $data, KpCase $kpCase): ProposalKp
    {
        ProposalKp::where('kp_case_id', $kpCase->id)
            ->where('is_active', true)
            ->update(['is_active' => false]);

        $mitraAktif = $kpCase->pengajuanMitraAktif;
        $namaMitra = $data['nama_mitra'] ?? $mitraAktif?->nama_mitra ?? null;
        $alamatMitra = $data['alamat_mitra'] ?? $mitraAktif?->alamat_mitra ?? null;

        if (! $namaMitra || ! $alamatMitra) {
            throw new Exception(
                'Data mitra tidak ditemukan. Pastikan pendaftaran KP Anda sudah memiliki data mitra.'
            );
        }

        $pengajuanMitra = $this->resolvePendingPengajuanMitra($kpCase, $namaMitra, $alamatMitra);

        $filePath = $data['file_proposal']->store('proposal-kp', 'public');

        return ProposalKp::create([
            'kp_case_id' => $kpCase->id,
            'pengajuan_mitra_kp_id' => $pengajuanMitra->id,
            'file_path' => $filePath,
            'status_dosen' => 'pending',
            'status_koorpro' => 'pending',
            'is_active' => true,
        ]);
    }

    public function getFileUrl(ProposalKp $proposal): string
    {
        return Storage::url($proposal->file_path);
    }

    private function getLatestKpCase(User $user): ?KpCase
    {
        return KpCase::with([
            'dosen.user',
            'periode',
            'pendaftaranKp.pengajuanMitraKp',
            'pengajuanMitraAktif',
        ])
            ->where('mahasiswa_id', $user->mahasiswa->id)
            ->latest()
            ->first();
    }

    private function getActiveProposal(?KpCase $kpCase): ?ProposalKp
    {
        if (! $kpCase) {
            return null;
        }

        return ProposalKp::with('pengajuanMitraKp')
            ->where('kp_case_id', $kpCase->id)
            ->where('is_active', true)
            ->first();
    }

    private function resolvePendingPengajuanMitra(KpCase $kpCase, string $namaMitra, string $alamatMitra): PengajuanMitraKp
    {
        $existingPending = PengajuanMitraKp::where('kp_case_id', $kpCase->id)
            ->where('status_penerimaan', 'pending')
            ->where('nama_mitra', $namaMitra)
            ->where('alamat_mitra', $alamatMitra)
            ->latest()
            ->first();

        if ($existingPending) {
            return $existingPending;
        }

        return PengajuanMitraKp::create([
            'kp_case_id' => $kpCase->id,
            'nama_mitra' => $namaMitra,
            'alamat_mitra' => $alamatMitra,
            'status_penerimaan' => 'pending',
        ]);
    }
}
