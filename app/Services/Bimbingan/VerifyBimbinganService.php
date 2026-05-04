<?php

namespace App\Services\Bimbingan;

use App\Enums\AssignmentStatus;
use App\Enums\StatusBimbingan;
use App\Enums\StatusPendaftaranKp;
use App\Enums\StatusPeriode;
use App\Http\Resources\BimbinganResource;
use App\Http\Resources\KpCaseResource;
use App\Http\Resources\Master\MahasiswaResource;
use App\Http\Resources\Pengajuan\PendaftaranKpResource;
use App\Http\Resources\Periode\PeriodeResource;
use App\Models\Bimbingan;
use App\Models\Dosen;
use App\Models\KpCase;
use App\Models\PendaftaranKp;
use App\Models\Periode;
use Exception;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class VerifyBimbinganService
{
    public function getAllPeriodes(): Collection
    {
        return Periode::orderByRaw("CASE WHEN status_periode = 'aktif' THEN 0 ELSE 1 END")
            ->orderByDesc('tahun_akademik')
            ->orderByDesc('semester')
            ->get()
            ->map(fn ($p) => [
                'id' => $p->id,
                'tahun_akademik' => $p->tahun_akademik,
                'semester' => $p->semester->value,
                'label' => $p->nama_periode,
                'is_active' => $p->status_periode === StatusPeriode::AKTIF,
            ]);
    }

    public function getActivePeriode(): ?Periode
    {
        return Periode::aktif();
    }

    public function getSummaryStats(Dosen $dosen, ?string $tahunAkademik = null, ?string $semester = null): array
    {
        $baseQuery = KpCase::where('dosen_id', $dosen->id)
            ->where('assignment_status', AssignmentStatus::PUBLISHED->value)
            ->when($tahunAkademik, function ($q, $tahun) {
                $q->whereHas('periode', fn ($pq) => $pq->where('tahun_akademik', $tahun));
            })
            ->when($semester, function ($q, $sms) {
                $q->whereHas('periode', fn ($pq) => $pq->where('semester', $sms));
            });

        $totalMahasiswa = (clone $baseQuery)->count();

        // Bimbingan stats
        $kpCaseIds = (clone $baseQuery)->pluck('id');

        $totalBimbingan = Bimbingan::whereIn('kp_case_id', $kpCaseIds)->count();
        $menungguPersetujuan = Bimbingan::whereIn('kp_case_id', $kpCaseIds)
            ->where('status', StatusBimbingan::MENUNGGU_PERSETUJUAN->value)
            ->count();
        $disetujui = Bimbingan::whereIn('kp_case_id', $kpCaseIds)
            ->where('status', StatusBimbingan::DISETUJUI->value)
            ->count();

        $periode = null;
        if ($tahunAkademik && $semester) {
            $periode = Periode::where('tahun_akademik', $tahunAkademik)
                ->where('semester', $semester)
                ->first();
        } elseif (! $tahunAkademik && ! $semester) {
            // If navigating to main page for the first time, we usually default to active
            // but if they chose "All", both are empty strings.
            // We'll handle the logic in controller to pass nulls for "All".
        }

        return [
            'total_mahasiswa' => $totalMahasiswa,
            'total_bimbingan' => $totalBimbingan,
            'menunggu' => $menungguPersetujuan,
            'disetujui' => $disetujui,
            'periode_label' => $periode ? $periode->nama_periode : 'Semua Periode',
        ];
    }

    public function getMahasiswaBimbingan(
        Dosen $dosen,
        ?string $tahunAkademik = null,
        ?string $semester = null,
        ?string $search = null,
        int $perPage = 10
    ): LengthAwarePaginator {
        $query = PendaftaranKp::with([
            'kpCase.mahasiswa.user',
            'kpCase.periode',
            'kpCase.dosen.user',
            'kpCase.proposalKp.pengajuanMitraKp',
            'kpCase.finalPengajuanMitra',
            'kpCase.pengajuanMitraAktif',
            'kpCase.laporanKp',
            'kpCase.pendaftaranSeminarHasilKp',
        ])
            ->whereHas('kpCase', function ($q) use ($dosen, $tahunAkademik, $semester) {
                $q->where('kp_cases.dosen_id', $dosen->id)
                    ->where('kp_cases.assignment_status', AssignmentStatus::PUBLISHED->value);

                if ($tahunAkademik) {
                    $q->whereHas('periode', fn ($pq) => $pq->where('tahun_akademik', $tahunAkademik));
                }
                if ($semester) {
                    $q->whereHas('periode', fn ($pq) => $pq->where('semester', $semester));
                }
            })
            ->where('pendaftaran_kps.status', StatusPendaftaranKp::LOLOS_VERIFIKASI);

        $query->when($search, function ($q, $searchTerm) {
            $q->whereHas('kpCase.mahasiswa', function ($m) use ($searchTerm) {
                $m->where('nim', 'like', "%{$searchTerm}%")
                    ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%{$searchTerm}%")
                    );
            });
        });

        $query->join('kp_cases', 'kp_cases.id', '=', 'pendaftaran_kps.kp_case_id')
            ->join('mahasiswas', 'mahasiswas.id', '=', 'kp_cases.mahasiswa_id')
            ->select('pendaftaran_kps.*')
            ->orderBy('mahasiswas.nim', 'asc');

        $paginator = $query->paginate($perPage)->withQueryString();

        $paginator->getCollection()->transform(function ($pendaftaran) {
            $pendaftaran->kpCase?->mahasiswa?->loadMissing('user');
            $kpCaseResource = KpCaseResource::make($pendaftaran->kpCase)->resolve();
            $pendaftaranResource = PendaftaranKpResource::make($pendaftaran)->resolve();
            $kpCase = $pendaftaran->kpCase;

            $activeProposal = $kpCase?->proposalKp;

            $namaMitra = $activeProposal?->pengajuanMitraKp?->nama_mitra
                ?? $kpCase?->finalPengajuanMitra?->nama_mitra
                ?? $kpCase?->pengajuanMitraAktif?->nama_mitra
                ?? '-';

            $proposal = $kpCase?->proposalKp;
            $laporan = $kpCase?->laporanKp;
            $semhas = $kpCase?->pendaftaranSeminarHasilKp;

            return array_merge($pendaftaranResource, [
                'mahasiswa' => $kpCaseResource['mahasiswa'],
                'periode' => $kpCaseResource['periode'],
                'nama_mitra' => $namaMitra,
                'proposal_kp' => $proposal ? [
                    'id' => $proposal->id,
                    'status_dosen' => $proposal->status_dosen,
                    'status_koorpro' => $proposal->status_koorpro,
                    'file_path' => $proposal->file_path,
                    'created_at' => $proposal->created_at->toIso8601String(),
                ] : null,
                'laporan_kp' => $laporan ? [
                    'id' => $laporan->id,
                    'status_dosen' => $laporan->status_dosen,
                    'status_koorpro' => $laporan->status_koorpro,
                    'file_path' => $laporan->file_path,
                    'created_at' => $laporan->created_at->toIso8601String(),
                ] : null,
                'pendaftaran_semhas_kp' => $semhas ? [
                    'id' => $semhas->id,
                    'status' => $semhas->status?->value,
                ] : null,
            ]);
        });

        return $paginator;
    }

    public function resolvePeriodeId(?int $requestedPeriodeId): ?int
    {
        if ($requestedPeriodeId) {
            return $requestedPeriodeId;
        }

        $periodeAktif = $this->getActivePeriode();

        return $periodeAktif?->id;
    }

    public function getKpCaseDetail(int $dosenId, int $kpCaseId): array
    {
        $kpCase = KpCase::with(['mahasiswa.user', 'periode'])
            ->where('id', $kpCaseId)
            ->where('dosen_id', $dosenId)
            ->where('assignment_status', AssignmentStatus::PUBLISHED->value)
            ->first();

        if (! $kpCase) {
            throw new Exception('Data bimbingan mahasiswa tidak ditemukan atau Anda tidak memiliki akses.');
        }

        $bimbingans = Bimbingan::where('kp_case_id', $kpCase->id)
            ->orderBy('tanggal_bimbingan', 'desc')
            ->orderBy('created_at', 'desc')
            ->get();

        return [
            'mahasiswa' => MahasiswaResource::make($kpCase->mahasiswa)->resolve(),
            'periode' => PeriodeResource::make($kpCase->periode)->resolve(),
            'bimbingans' => BimbinganResource::collection($bimbingans)->resolve(),
        ];
    }

    public function approveBimbingan(int $dosenId, int $bimbinganId): Bimbingan
    {
        $bimbingan = Bimbingan::with('kpCase')->findOrFail($bimbinganId);

        if ($bimbingan->kpCase->dosen_id !== $dosenId) {
            throw new Exception('Anda tidak memiliki akses untuk menyetujui bimbingan ini.');
        }

        if ($bimbingan->status === StatusBimbingan::DISETUJUI) {
            throw new Exception('Bimbingan ini sudah disetujui.');
        }

        $bimbingan->update([
            'status' => StatusBimbingan::DISETUJUI,
        ]);

        return $bimbingan->fresh();
    }
}
