<?php

namespace App\Services\Dokumen;

use App\Models\KpCase;
use App\Models\LaporanKp;
use App\Models\ProposalKp;
use App\Models\User;
use Exception;

class LaporanVerificationService
{
    public function getLaporanDetailForMahasiswa(int $mahasiswaId, User $user): array
    {
        $kpCase = KpCase::with(['mahasiswa.user', 'periode'])
            ->where('mahasiswa_id', $mahasiswaId)
            ->where('dosen_id', $user->dosen->id)
            ->latest()
            ->first();

        if (!$kpCase) {
            throw new Exception('Mahasiswa bukan bimbingan Anda.');
        }

        $laporan = LaporanKp::where('kp_case_id', $kpCase->id)->first();

        return [
            'mahasiswa' => $kpCase->mahasiswa,
            'periode'   => $kpCase->periode,
            'laporan'   => $laporan?->toFormattedArray(),
        ];
    }

    public function verifyLaporan(LaporanKp $laporan, string $status, User $user): void
    {
        $role = $this->getUserRole($user);

        if ($role === 'koorpro' && !$laporan->isApprovedByDosen()) {
            throw new Exception('Laporan belum disetujui oleh Dosen Pembimbing.');
        }

        $this->updateVerificationStatus($laporan, $status, $role);
    }

    private function updateVerificationStatus(LaporanKp $laporan, string $status, string $role): void
    {
        $statusColumn     = "status_{$role}";
        $verifiedAtColumn = "{$role}_verified_at";

        $updateData = [$statusColumn => $status];
        if ($status === 'approved') {
            $updateData[$verifiedAtColumn] = now();
        }

        $laporan->update($updateData);
    }

    private function getUserRole(User $user): string
    {
        if ($user->isKoorpro()) {
            return 'koorpro';
        }

        if ($user->isDosen()) {
            return 'dosen';
        }

        throw new Exception('Unauthorized');
    }
}
