<?php

namespace App\Services\Dokumen;

use App\Models\KpCase;
use App\Models\ProposalKp;
use App\Models\User;
use Exception;
use Illuminate\Support\Facades\Storage;

/**
 * Service untuk verifikasi proposal oleh dosen dan koorpro.
 */
class ProposalVerificationService
{
    public function getProposalDetailForMahasiswa(int $mahasiswaId, User $user): array
    {
        $kpCase = KpCase::with(['mahasiswa.user', 'periode'])
            ->where('mahasiswa_id', $mahasiswaId)
            ->where('dosen_id', $user->dosen->id)
            ->latest()
            ->first();

        if (!$kpCase) {
            throw new Exception('Mahasiswa bukan bimbingan Anda.');
        }

        return [
            'mahasiswa' => $kpCase->mahasiswa,
            'periode'   => $kpCase->periode,
            'proposals' => $this->formatProposalsForKpCase($kpCase->id),
        ];
    }

    public function verifyProposal(ProposalKp $proposal, string $status, User $user): void
    {
        if (!$proposal->is_active) {
            throw new Exception('Proposal ini sudah tidak aktif (mahasiswa telah mengupload revisi baru).');
        }

        $role = $this->getUserRole($user);

        if ($role === 'koorpro' && !$proposal->isApprovedByDosen()) {
            throw new Exception('Proposal belum disetujui oleh Dosen Pembimbing.');
        }

        $this->updateVerificationStatus($proposal, $status, $role);
    }

    private function formatProposalsForKpCase(int $kpCaseId): array
    {
        $proposalsData = ProposalKp::with('pengajuanMitraKp')
            ->where('kp_case_id', $kpCaseId)
            ->orderBy('created_at', 'desc')
            ->get();

        return $proposalsData->map(function ($proposal) {
            return [
                'id'                  => $proposal->id,
                'file_path'           => $proposal->file_path,
                'file_url'            => Storage::url($proposal->file_path),
                'created_at'          => $proposal->created_at,
                'updated_at'          => $proposal->updated_at,
                'status_dosen'        => $proposal->status_dosen,
                'status_koorpro'      => $proposal->status_koorpro,
                'is_active'           => (bool) $proposal->is_active,
                // Data mitra dari relasi, bukan kolom langsung
                'nama_mitra'          => $proposal->pengajuanMitraKp?->nama_mitra,
                'alamat_mitra'        => $proposal->pengajuanMitraKp?->alamat_mitra,
                'status_penerimaan'   => $proposal->pengajuanMitraKp?->status_penerimaan,
            ];
        })->toArray();
    }

    private function updateVerificationStatus(ProposalKp $proposal, string $status, string $role): void
    {
        $statusColumn    = "status_{$role}";
        $verifiedAtColumn = "{$role}_verified_at";

        $updateData = [$statusColumn => $status];

        if ($status === 'approved') {
            $updateData[$verifiedAtColumn] = now();
        }

        $proposal->update($updateData);
    }

    private function getUserRole(User $user): string
    {
        if ($user->isKoorpro()) {
            return 'koorpro';
        }

        if ($user->isDosen()) {
            return 'dosen';
        }

        abort(403, 'Unauthorized');
    }
}
