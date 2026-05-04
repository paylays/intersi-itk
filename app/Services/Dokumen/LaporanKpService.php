<?php

namespace App\Services\Dokumen;

use App\Models\KpCase;
use App\Models\LaporanKp;
use App\Models\ProposalKp;
use App\Models\User;
use Exception;
use Illuminate\Support\Facades\Storage;

class LaporanKpService
{
    public function getFormData(User $user): array
    {
        $kpCase = $this->getLatestKpCase($user);
        $laporan = $this->getLaporan($kpCase);

        $canUploadLaporan = false;
        $uploadLaporanBlockReason = '';

        if (! $kpCase) {
            $uploadLaporanBlockReason = 'Data Pendaftaran KP tidak ditemukan.';
        } elseif ($kpCase->isKonversiMagang()) {
            $uploadLaporanBlockReason = 'Mahasiswa ini sudah dikonversi dari magang. Alur regular KP tidak dapat dilanjutkan.';
        } elseif (! $kpCase->hasDosen()) {
            $uploadLaporanBlockReason = 'Anda belum memiliki Dosen Pembimbing.';
        } elseif ($laporan) {
            $uploadLaporanBlockReason = 'Anda telah mengajukan laporan KP. Pengajuan hanya dapat dilakukan satu kali.';
        } else {
            $proposal = ProposalKp::where('kp_case_id', $kpCase->id)
                ->where('is_active', true)
                ->first();

            if (! $proposal || ! $proposal->isFullyApproved()) {
                $uploadLaporanBlockReason = 'Proposal KP Anda belum mendapatkan persetujuan lengkap dari Dosen dan Koorpro.';
            } else {
                $canUploadLaporan = true;
            }
        }

        return [
            'kpCase' => $kpCase,
            'laporan' => $laporan,
            'canUploadLaporan' => $canUploadLaporan,
            'uploadLaporanBlockReason' => $uploadLaporanBlockReason,
            'dosenName' => $kpCase?->dosen?->user?->name ?? '-',
            'isLaporanApproved' => $laporan?->isFullyApproved() ?? false,
            'laporanStatus' => [
                'dosen' => $laporan?->status_dosen,
                'koorpro' => $laporan?->status_koorpro,
            ],
        ];
    }

    public function uploadLaporan(array $data, User $user): LaporanKp
    {
        $kpCase = $this->getLatestKpCase($user);

        if (! $kpCase) {
            throw new Exception('Data Pendaftaran KP tidak ditemukan.');
        }

        if ($kpCase->isKonversiMagang()) {
            throw new Exception('Mahasiswa ini sudah dikonversi dari magang. Alur regular KP tidak dapat dilanjutkan.');
        }

        if (! $kpCase->hasDosen()) {
            throw new Exception('Anda belum memiliki Dosen Pembimbing.');
        }

        $existing = LaporanKp::where('kp_case_id', $kpCase->id)->first();
        if ($existing) {
            throw new Exception('Laporan KP sudah pernah diajukan. Pengajuan hanya dapat dilakukan satu kali.');
        }

        $proposal = ProposalKp::where('kp_case_id', $kpCase->id)
            ->where('is_active', true)
            ->first();

        if (! $proposal || ! $proposal->isFullyApproved()) {
            throw new Exception('Proposal KP belum mendapatkan persetujuan lengkap dari Dosen dan Koorpro.');
        }

        $filePath = $data['file_laporan']->store('laporan-kp', 'public');

        return LaporanKp::create([
            'kp_case_id' => $kpCase->id,
            'file_path' => $filePath,
            'status_dosen' => 'pending',
            'status_koorpro' => 'pending',
        ]);
    }

    public function getFileUrl(LaporanKp $laporan): string
    {
        return Storage::url($laporan->file_path);
    }

    private function getLatestKpCase(User $user): ?KpCase
    {
        return KpCase::with(['dosen.user', 'periode', 'pendaftaranKp'])
            ->where('mahasiswa_id', $user->mahasiswa->id)
            ->latest()
            ->first();
    }

    private function getLaporan(?KpCase $kpCase): ?LaporanKp
    {
        if (! $kpCase) {
            return null;
        }

        return LaporanKp::where('kp_case_id', $kpCase->id)->first();
    }
}
