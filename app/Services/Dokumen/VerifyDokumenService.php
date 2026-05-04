<?php

namespace App\Services\Dokumen;

use App\Models\KpCase;
use App\Models\LaporanKp;
use App\Models\ProposalKp;
use App\Models\User;
use Exception;

class VerifyDokumenService
{
    public function getDashboardData(User $user, array $filters = [])
    {
        $isKoorpro = $user->isKoorpro();
        $isDosen = $user->isDosen();

        if (! $isKoorpro && ! $isDosen) {
            throw new Exception('User tidak memiliki akses untuk dashboard verifikasi.');
        }

        $kpCases = KpCase::with([
            'mahasiswa.user',
            'dosen.user',
            'periode',
            'pendaftaranKp',
            'finalPengajuanMitra',
        ])
            ->where(function ($query) {
                $query->whereHas('proposalKp')
                    ->orWhereHas('laporanKp');
            })
            ->when($isDosen && ! $isKoorpro, function ($query) use ($user) {
                $query->where('dosen_id', $user->dosen->id);
            })
            ->when($filters['search'] ?? null, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->whereHas('mahasiswa', function ($sq) use ($search) {
                        $sq->where('nama', 'like', "%{$search}%")
                            ->orWhere('nim', 'like', "%{$search}%");
                    })->orWhereHas('finalPengajuanMitra', function ($sq) use ($search) {
                        $sq->where('nama_mitra', 'like', "%{$search}%");
                    });
                });
            })
            ->when($filters['tahun_akademik'] ?? null, function ($query, $tahun) {
                $query->whereHas('periode', fn ($q) => $q->where('tahun_akademik', $tahun));
            })
            ->when($filters['semester'] ?? null, function ($query, $semester) {
                $query->whereHas('periode', fn ($q) => $q->where('semester', $semester));
            })
            ->get();

        $allProposals = ProposalKp::with('pengajuanMitraKp')
            ->whereIn('kp_case_id', $kpCases->pluck('id'))
            ->orderBy('created_at', 'desc')
            ->get()
            ->groupBy('kp_case_id');

        $allLaporan = LaporanKp::whereIn('kp_case_id', $kpCases->pluck('id'))
            ->get()
            ->keyBy('kp_case_id');

        $data = $kpCases->map(function ($kpCase) use ($allProposals, $allLaporan) {
            $kpCaseProposals = collect($allProposals->get($kpCase->id, []));
            $activeProposal = $kpCaseProposals->firstWhere('is_active', true);
            $laporan = $allLaporan->get($kpCase->id);

            return [
                'kp_case_id'        => $kpCase->id,
                'mahasiswa'         => \App\Http\Resources\Master\MahasiswaResource::make($kpCase->mahasiswa)->resolve(),
                'periode'           => $kpCase->periode,
                'active_proposal'   => $activeProposal ? [
                    'id'             => $activeProposal->id,
                    'status_koorpro' => $activeProposal->status_koorpro,
                    'status_dosen'   => $activeProposal->status_dosen,
                    'file_path'      => $activeProposal->file_path,
                    'mitra'          => $activeProposal->pengajuanMitraKp ? [
                        'nama_mitra'   => $activeProposal->pengajuanMitraKp->nama_mitra,
                        'alamat_mitra' => $activeProposal->pengajuanMitraKp->alamat_mitra,
                    ] : null,
                ] : null,
                'proposals_history' => $kpCaseProposals->map(fn($p) => [
                    'id'             => $p->id,
                    'status_koorpro' => $p->status_koorpro,
                    'status_dosen'   => $p->status_dosen,
                    'file_path'      => $p->file_path,
                    'is_active'      => $p->is_active,
                    'created_at'     => $p->created_at,
                ]),
                'laporan'           => $laporan instanceof LaporanKp ? $laporan->toFormattedArray() : null,
            ];
        });

        if ($status = $filters['status'] ?? null) {
            $data = $data->filter(function ($item) use ($status, $isDosen, $isKoorpro) {
                $rolePrefix = ($isDosen && ! $isKoorpro) ? 'status_dosen' : 'status_koorpro';
                $propStatus = $item['active_proposal'][$rolePrefix] ?? null;
                $lapStatus = $item['laporan'][$rolePrefix] ?? null;

                if ($status === 'waiting') {
                    return ($propStatus && $propStatus !== 'approved') || ($lapStatus && $lapStatus !== 'approved');
                }
                if ($status === 'approved') {
                    return $propStatus === 'approved' || $lapStatus === 'approved';
                }
                if ($status === 'rejected') {
                    return $propStatus === 'rejected' || $lapStatus === 'rejected';
                }

                return true;
            });
        }

        return $data->values()->toArray();
    }
}
