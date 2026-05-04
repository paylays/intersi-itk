<?php

namespace App\Services\Dokumen;

use App\Models\KpCase;
use App\Models\ProposalKp;
use App\Models\User;
use Illuminate\Support\Facades\Storage;

class ProposalHistoryService
{
    public function getHistory(User $user): array
    {
        $kpCase = KpCase::where('mahasiswa_id', $user->mahasiswa->id)
            ->latest()
            ->first();

        if (!$kpCase) {
            return [];
        }

        $proposals = ProposalKp::with('pengajuanMitraKp')
            ->where('kp_case_id', $kpCase->id)
            ->orderBy('created_at', 'desc')
            ->get();

        return $proposals
            ->filter(fn ($proposal) => $proposal instanceof ProposalKp)
            ->map(fn (ProposalKp $proposal) => $this->formatProposal($proposal))
            ->toArray();
    }

    public function getHistoryExcludingCurrent(ProposalKp $currentProposal): array
    {
        $allProposals = ProposalKp::with('pengajuanMitraKp')
            ->where('kp_case_id', $currentProposal->kpCase->id)
            ->orderBy('created_at', 'desc')
            ->get();

        return $allProposals
            ->filter(fn ($item) => $item instanceof ProposalKp && $item->id !== $currentProposal->id)
            ->map(fn (ProposalKp $item) => $this->formatProposal($item))
            ->values()
            ->toArray();
    }

    public function formatProposal(ProposalKp $proposal): array
    {
        return [
            'id'                  => $proposal->id,
            'file_path'           => $proposal->file_path,
            'file_url'            => Storage::url($proposal->file_path),
            'nama_mitra'          => $proposal->pengajuanMitraKp?->nama_mitra,
            'alamat_mitra'        => $proposal->pengajuanMitraKp?->alamat_mitra,
            'status_penerimaan'   => $proposal->pengajuanMitraKp?->status_penerimaan,
            'created_at'        => $proposal->created_at,
            'updated_at'          => $proposal->updated_at,
            'status_dosen'        => $proposal->status_dosen,
            'status_koorpro'      => $proposal->status_koorpro,
            'dosen_verified_at'   => $proposal->dosen_verified_at,
            'koorpro_verified_at' => $proposal->koorpro_verified_at,
            'is_active'           => (bool) $proposal->is_active,
        ];
    }
}
