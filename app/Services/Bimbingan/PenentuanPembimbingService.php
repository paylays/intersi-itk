<?php

namespace App\Services\Bimbingan;

use App\Enums\AssignmentStatus;
use App\Enums\StatusPendaftaranKp;
use App\Models\Dosen;
use App\Models\PendaftaranKp;
use App\Models\Periode;
use Carbon\Carbon;
use Exception;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PenentuanPembimbingService
{
    public function getData(?int $periodeId = null): array
    {
        $periode = $this->resolvePeriode($periodeId);

        if (! $periode) {
            return $this->buildEmptyResponse();
        }

        return [
            'dosens' => $this->getDosenWithAssignments($periode),
            'unassigned' => $this->getUnassignedMahasiswa($periode),
            'periode' => $periode,
        ];
    }

    public function assignPembimbing(int $pendaftaranId, ?int $dosenId): PendaftaranKp
    {
        return DB::transaction(function () use ($pendaftaranId, $dosenId) {
            $pendaftaran = PendaftaranKp::findOrFail($pendaftaranId);

            $this->validatePendaftaranStatus($pendaftaran);
            $this->validateActivePeriode($pendaftaran);

            $pendaftaran->kpCase->update([
                'dosen_id' => $dosenId,
                'assignment_status' => AssignmentStatus::PUBLISHED,
                'published_at' => Carbon::now(),
            ]);

            return $pendaftaran->fresh();
        });
    }

    public function draftAssignPembimbing(array $pendaftaranIds, int $dosenId): int
    {
        return DB::transaction(function () use ($pendaftaranIds, $dosenId) {
            /** @var \Illuminate\Database\Eloquent\Collection<int, PendaftaranKp> $pendaftarans */
            $pendaftarans = PendaftaranKp::with('kpCase')
                ->whereIn('id', $pendaftaranIds)
                ->lockForUpdate()
                ->get();

            foreach ($pendaftarans as $pendaftaran) {
                $this->validatePendaftaranStatus($pendaftaran);
                $this->validateActivePeriode($pendaftaran);

                $kpCase = $pendaftaran->kpCase;
                $kpCase->dosen_id = $dosenId;
                $kpCase->assignment_status = AssignmentStatus::DRAFT;
                $kpCase->published_at = null;
                $kpCase->save();
            }

            return $pendaftarans->count();
        });
    }

    public function publishAssignments(array $pendaftaranIds): int
    {
        return DB::transaction(function () use ($pendaftaranIds) {
            $now = Carbon::now();

            $pendaftarans = PendaftaranKp::with('kpCase')
                ->whereIn('id', $pendaftaranIds)
                ->lockForUpdate()
                ->get();

            $publishedCount = 0;

            foreach ($pendaftarans as $pendaftaran) {
                $kpCase = $pendaftaran->kpCase;

                if (blank($kpCase->dosen_id)) {
                    throw ValidationException::withMessages([
                        'pendaftaran_ids' => "Pendaftaran #{$pendaftaran->id} belum punya pembimbing.",
                    ]);
                }

                if ($kpCase->assignment_status === AssignmentStatus::PUBLISHED) {
                    continue;
                }

                $kpCase->assignment_status = AssignmentStatus::PUBLISHED;
                $kpCase->published_at = $now;
                $kpCase->save();

                $publishedCount++;
            }

            return $publishedCount;
        });
    }

    private function resolvePeriode(?int $periodeId): ?Periode
    {
        if ($periodeId) {
            return Periode::find($periodeId);
        }

        return Periode::aktif();
    }

    private function buildEmptyResponse(): array
    {
        return [
            'dosens' => [],
            'unassigned' => [],
            'periode' => null,
        ];
    }

    private function getDosenWithAssignments(Periode $periode): Collection
    {
        return Dosen::with(['user', 'kpCases' => function ($q) use ($periode) {
            $q->where('periode_id', $periode->id)
                ->whereHas('pendaftaranKp', function ($sq) {
                    $sq->where('status', StatusPendaftaranKp::LOLOS_VERIFIKASI);
                })
                ->with('pendaftaranKp', 'mahasiswa.user');
        }])
            ->get()
            ->map(fn (Dosen $dosen) => $this->formatDosenData($dosen));
    }

    private function getUnassignedMahasiswa(Periode $periode): Collection
    {
        return PendaftaranKp::whereHas('kpCase', function ($q) use ($periode) {
            $q->where('periode_id', $periode->id)
                ->whereNull('dosen_id');
        })
            ->where('status', StatusPendaftaranKp::LOLOS_VERIFIKASI)
            ->with('kpCase.mahasiswa.user')
            ->get()
            ->map(fn (PendaftaranKp $pendaftaran) => $this->formatMahasiswaData($pendaftaran));
    }

    private function formatDosenData(Dosen $dosen): array
    {
        $tasks = $dosen->kpCases->map(function ($kpCase) {
            if ($kpCase->pendaftaranKp) {
                return $this->formatMahasiswaData($kpCase->pendaftaranKp);
            }

            return null;
        })
            ->filter()
            ->values();

        return [
            'id' => $dosen->id,
            'name' => $dosen->user->name ?? $dosen->nama_dosen,
            'type' => 'dosen',
            'photo' => $dosen->user->photo ?? null,
            'tasks' => $tasks,
        ];
    }

    private function formatMahasiswaData(PendaftaranKp $pendaftaran): array
    {
        if (! $pendaftaran->relationLoaded('kpCase')) {
            $pendaftaran->load('kpCase.mahasiswa.user');
        }

        $kpCase = $pendaftaran->kpCase;
        $mahasiswa = $kpCase?->mahasiswa;
        $user = $mahasiswa?->user;

        $displayName = $user->name ?? $mahasiswa->nama ?? 'Mahasiswa Unknown';
        $nim = $mahasiswa->nim ?? '-';

        return [
            'id' => $pendaftaran->id,
            'name' => sprintf('%s (%s)', $displayName, $nim),
            'type' => 'mahasiswa',
            'photo' => $user->photo ?? null,
            'assignment_status' => $kpCase?->assignment_status,
            'published_at' => $kpCase?->published_at?->format('d M Y H:i'),
            'tasks' => [],
        ];
    }

    private function validatePendaftaranStatus(PendaftaranKp $pendaftaran): void
    {
        if ($pendaftaran->status !== StatusPendaftaranKp::LOLOS_VERIFIKASI) {
            throw new Exception('Hanya pendaftaran dengan status LOLOS VERIFIKASI yang bisa diberikan pembimbing.');
        }
    }

    private function validateActivePeriode(PendaftaranKp $pendaftaran): void
    {
        $periodeAktif = Periode::aktif();

        if (! $periodeAktif) {
            throw new Exception('Tidak ada periode aktif saat ini.');
        }

        if ($pendaftaran->kpCase->periode_id !== $periodeAktif->id) {
            throw new Exception('Pendaftaran tidak termasuk dalam periode aktif. Tidak dapat mengubah pembimbing.');
        }
    }
}
