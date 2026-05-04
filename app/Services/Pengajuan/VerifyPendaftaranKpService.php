<?php

namespace App\Services\Pengajuan;

use App\Enums\StatusPendaftaranKp;
use App\Models\PendaftaranKp;
use Exception;
use Illuminate\Support\Facades\DB;
use App\Enums\StatusKp;
use App\Http\Resources\KpCaseResource;
use App\Http\Resources\Pengajuan\PendaftaranKpResource;
use App\Models\Periode;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class VerifyPendaftaranKpService
{
    public function getPendaftaranList(array $filters, int $perPage = 10): LengthAwarePaginator
    {
        $pendaftarans = PendaftaranKp::with([
                'kpCase.mahasiswa.user',
                'kpCase.periode',
                'kpCase.dosen.user',
                'pengajuanMitraKp',
            ])
            ->filter($filters)
            ->join('kp_cases', 'kp_cases.id', '=', 'pendaftaran_kps.kp_case_id')
            ->join('periode_kps', 'periode_kps.id', '=', 'kp_cases.periode_id')
            ->join('mahasiswas', 'mahasiswas.id', '=', 'kp_cases.mahasiswa_id')
            ->select('pendaftaran_kps.*')
            ->orderByRaw("CASE WHEN periode_kps.status_periode = 'aktif' THEN 0 ELSE 1 END")
            ->orderByDesc('periode_kps.id')
            ->orderBy('mahasiswas.nim', 'asc')
            ->paginate($perPage)
            ->withQueryString();

        $pendaftarans->getCollection()->transform(function ($pendaftaran) {
            return [
                'pendaftaran' => PendaftaranKpResource::make($pendaftaran)->resolve(),
                'kpCase'      => KpCaseResource::make($pendaftaran->kpCase)->resolve(),
            ];
        });

        return $pendaftarans;
    }

    public function getAllPeriodes(): Collection
    {
        return Periode::orderByDesc('tahun_akademik')
            ->orderByDesc('semester')
            ->get();
    }

    public function getActivePeriode(): ?Periode
    {
        return Periode::aktif();
    }

    public function getSummaryStats(): array
    {
        $activePeriode = $this->getActivePeriode();

        $summaryStats = [
            'periode_label' => $activePeriode ? $activePeriode->nama_periode : 'Tidak Ada Periode Aktif',
            'total'    => 0,
            'menunggu' => 0,
            'lolos'    => 0,
            'gagal'    => 0,
        ];

        if ($activePeriode) {
            $stats = PendaftaranKp::whereHas('kpCase', fn($q) => $q->where('periode_id', $activePeriode->id))
                ->selectRaw("
                    count(*) as total,
                    sum(case when status = 'MENUNGGU_VERIFIKASI' then 1 else 0 end) as menunggu,
                    sum(case when status = 'LOLOS_VERIFIKASI' then 1 else 0 end) as lolos,
                    sum(case when status = 'GAGAL_VERIFIKASI' then 1 else 0 end) as gagal
                ")
                ->first();

            if ($stats) {
                $summaryStats['total']    = (int) $stats->total;
                $summaryStats['menunggu'] = (int) $stats->menunggu;
                $summaryStats['lolos']    = (int) $stats->lolos;
                $summaryStats['gagal']    = (int) $stats->gagal;
            }
        }

        return $summaryStats;
    }

    public function verifyPendaftaran(PendaftaranKp $pendaftaran, string $status, ?string $catatan = null): bool
    {
        return DB::transaction(function () use ($pendaftaran, $status, $catatan) {
            $this->validateVerificationStatus($status);

            $updated = $pendaftaran->update([
                'status'            => $status,
                'catatan_penolakan' => $status === StatusPendaftaranKp::GAGAL_VERIFIKASI->value ? $catatan : null,
            ]);

            return $updated;
        });
    }

    public function updateStatusKp(PendaftaranKp $pendaftaran, string $statusKp): bool
    {
        return DB::transaction(function () use ($pendaftaran, $statusKp) {
            $this->validateStatusKp($statusKp);
            $this->validatePendaftaranForStatusUpdate($pendaftaran);

            return $pendaftaran->kpCase->update([
                'status_kp' => $statusKp
            ]);
        });
    }

    public function deletePendaftaran(PendaftaranKp $pendaftaran): bool
    {
        if (!$pendaftaran->canBeDeleted()) {
            throw new Exception('Pendaftaran dengan status LOLOS tidak dapat dihapus.');
        }

        return $pendaftaran->delete();
    }

    // ==================== PRIVATE HELPER METHODS ====================

    private function validateVerificationStatus(string $status): void
    {
        $validStatuses = [
            StatusPendaftaranKp::LOLOS_VERIFIKASI->value,
            StatusPendaftaranKp::GAGAL_VERIFIKASI->value
        ];

        if (!in_array($status, $validStatuses)) {
            throw new Exception('Status verifikasi tidak valid.');
        }
    }

    private function validateStatusKp(string $statusKp): void
    {
        if (!StatusKp::tryFrom($statusKp)) {
            throw new Exception('Status KP mahasiswa tidak valid.');
        }
    }

    private function validatePendaftaranForStatusUpdate(PendaftaranKp $pendaftaran): void
    {
        if ($pendaftaran->status !== StatusPendaftaranKp::LOLOS_VERIFIKASI) {
            throw new Exception('Status KP mahasiswa hanya bisa diupdate untuk pendaftaran dengan status LOLOS.');
        }
    }
}
