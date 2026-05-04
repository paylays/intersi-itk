<?php

namespace App\Services\Pengajuan;

use App\Enums\AssignmentStatus;
use App\Enums\StatusPendaftaranKp;
use App\Enums\StatusPendaftaranSeminarHasilKp;
use App\Enums\StatusPeriode;
use App\Http\Resources\KpCaseResource;
use App\Http\Resources\Pengajuan\PendaftaranSeminarHasilKpResource;
use App\Http\Resources\Penilaian\PenilaianDosenResource;
use App\Models\Dosen;
use App\Models\KpCase;
use App\Models\PendaftaranKp;
use App\Models\PendaftaranSeminarHasilKp;
use App\Models\Periode;
use Exception;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class VerifyPendaftaranSeminarHasilKpService
{
    public function getPendaftaranList(array $filters, int $perPage = 10): LengthAwarePaginator
    {
        $pendaftarans = PendaftaranSeminarHasilKp::with([
            'kpCase.mahasiswa.user',
            'kpCase.periode',
            'kpCase.dosen.user',
            'kpCase.finalPengajuanMitra',
        ])
            ->where('is_active', true)
            ->filter($filters)
            ->join('kp_cases', 'kp_cases.id', '=', 'pendaftaran_seminar_hasil_kps.kp_case_id')
            ->join('periode_kps', 'periode_kps.id', '=', 'kp_cases.periode_id')
            ->join('mahasiswas', 'mahasiswas.id', '=', 'kp_cases.mahasiswa_id')
            ->select('pendaftaran_seminar_hasil_kps.*')
            ->orderByRaw("CASE WHEN periode_kps.status_periode = 'aktif' THEN 0 ELSE 1 END")
            ->orderByDesc('periode_kps.id')
            ->orderBy('mahasiswas.nim', 'asc')
            ->paginate($perPage)
            ->withQueryString();

        $pendaftarans->getCollection()->transform(function ($pendaftaran) {
            return [
                'pendaftaran' => PendaftaranSeminarHasilKpResource::make($pendaftaran)->resolve(),
                'kpCase' => KpCaseResource::make($pendaftaran->kpCase)->resolve(),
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

    /**
     * @return Collection<int, array{id:int,label:string,is_active:bool}>
     */
    public function getAllPeriodesForDosen(): Collection
    {
        return Periode::orderByRaw("CASE WHEN status_periode = 'aktif' THEN 0 ELSE 1 END")
            ->orderByDesc('tahun_akademik')
            ->orderByDesc('semester')
            ->get()
            ->map(fn ($periode) => [
                'id' => $periode->id,
                'label' => $periode->nama_periode,
                'is_active' => $periode->status_periode === StatusPeriode::AKTIF,
            ]);
    }

    public function resolvePeriodeId(?int $requestedPeriodeId): ?int
    {
        if ($requestedPeriodeId) {
            return $requestedPeriodeId;
        }

        return Periode::aktif()?->id;
    }

    public function getMahasiswaSeminarHasil(
        Dosen $dosen,
        ?int $periodeId = null,
        ?string $search = null,
        int $perPage = 10
    ): LengthAwarePaginator {
        $query = PendaftaranKp::with([
            'kpCase.mahasiswa.user',
            'kpCase.periode',
            'kpCase.finalPengajuanMitra',
            'kpCase.pendaftaranSeminarHasilKp',
            'kpCase.penilaianDosen',
        ])
            ->whereHas('kpCase', function ($q) use ($dosen, $periodeId) {
                $q->where('dosen_id', $dosen->id)
                    ->where('assignment_status', AssignmentStatus::PUBLISHED->value)
                    ->when($periodeId, fn ($sq) => $sq->where('periode_id', $periodeId));
            })
            ->where('status', StatusPendaftaranKp::LOLOS_VERIFIKASI);

        $query->when($search, function ($q, $searchTerm) {
            $q->whereHas('kpCase.mahasiswa', function ($m) use ($searchTerm) {
                $m->where('nim', 'like', "%{$searchTerm}%")
                    ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%{$searchTerm}%"));
            });
        });

        $query->join('kp_cases', 'kp_cases.id', '=', 'pendaftaran_kps.kp_case_id')
            ->join('mahasiswas', 'mahasiswas.id', '=', 'kp_cases.mahasiswa_id')
            ->select('pendaftaran_kps.*')
            ->orderBy('mahasiswas.nim', 'asc');

        $paginator = $query->paginate($perPage)->withQueryString();

        $paginator->getCollection()->transform(function (PendaftaranKp $pendaftaranKp) {
            $kpCase = $pendaftaranKp->kpCase;
            $seminar = $kpCase?->pendaftaranSeminarHasilKp;
            $penilaian = $kpCase?->penilaianDosen;

            return [
                'id' => $pendaftaranKp->id,
                'kp_case_id' => $kpCase?->id,
                'mahasiswa' => [
                    'id' => $kpCase?->mahasiswa?->id,
                    'nama' => $kpCase?->mahasiswa?->nama,
                    'nim' => $kpCase?->mahasiswa?->nim,
                ],
                'periode' => [
                    'id' => $kpCase?->periode?->id,
                    'semester' => $kpCase?->periode?->semester,
                    'tahun_akademik' => $kpCase?->periode?->tahun_akademik,
                    'status_periode' => $kpCase?->periode?->status_periode?->value,
                ],
                'nama_mitra' => $kpCase?->finalPengajuanMitra?->nama_mitra ?? $kpCase?->mitra_final ?? '-',
                'alamat_mitra' => $kpCase?->finalPengajuanMitra?->alamat_mitra ?? '-',
                'status_kp' => $kpCase?->status_kp?->value,
                'is_finalized' => $kpCase?->isFinalized() ?? false,
                'can_input_nilai' => $kpCase ? $this->canInputNilai($kpCase) : false,
                'pendaftaran_semhas_kp' => $seminar ? [
                    'id' => $seminar->id,
                    'judul_kp' => $seminar->judul_kp,
                    'status' => $seminar->status?->value,
                    'file_laporan_kp_path' => $seminar->file_laporan_kp_path,
                    'form_kp002_path' => $seminar->form_kp002_path,
                    'form_kp003_path' => $seminar->form_kp003_path,
                    'form_kp004_path' => $seminar->form_kp004_path,
                    'form_kp007_path' => $seminar->form_kp007_path,
                    'surat_publikasi_path' => $seminar->surat_publikasi_path,
                    'surat_orisinalitas_path' => $seminar->surat_orisinalitas_path,
                    'surat_selesai_kp_path' => $seminar->surat_selesai_kp_path,
                    'sertifikat_selesai_kp_path' => $seminar->sertifikat_selesai_kp_path,
                ] : null,
                'penilaian_dosen' => $penilaian
                    ? PenilaianDosenResource::make($penilaian)->resolve()
                    : null,
            ];
        });

        return $paginator;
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
            'total' => 0,
            'menunggu' => 0,
            'lolos' => 0,
            'gagal' => 0,
        ];

        if ($activePeriode) {
            $stats = PendaftaranSeminarHasilKp::whereHas('kpCase', fn ($q) => $q->where('periode_id', $activePeriode->id))
                ->where('is_active', true)
                ->selectRaw("\n                    count(*) as total,\n                    sum(case when status = 'MENUNGGU_VERIFIKASI' then 1 else 0 end) as menunggu,\n                    sum(case when status = 'LOLOS_VERIFIKASI' then 1 else 0 end) as lolos,\n                    sum(case when status = 'GAGAL_VERIFIKASI' then 1 else 0 end) as gagal\n                ")
                ->first();

            if ($stats) {
                $summaryStats['total'] = (int) $stats->total;
                $summaryStats['menunggu'] = (int) $stats->menunggu;
                $summaryStats['lolos'] = (int) $stats->lolos;
                $summaryStats['gagal'] = (int) $stats->gagal;
            }
        }

        return $summaryStats;
    }

    public function verifyPendaftaran(PendaftaranSeminarHasilKp $pendaftaran, string $status, ?string $catatan = null): bool
    {
        return DB::transaction(function () use ($pendaftaran, $status, $catatan) {
            $this->validateVerificationStatus($status);

            return $pendaftaran->update([
                'status' => $status,
                'catatan_penolakan' => $status === StatusPendaftaranSeminarHasilKp::GAGAL_VERIFIKASI->value ? $catatan : null,
            ]);
        });
    }

    public function deletePendaftaran(PendaftaranSeminarHasilKp $pendaftaran): bool
    {
        if (! $pendaftaran->canBeDeleted()) {
            throw new Exception('Pendaftaran dengan status LOLOS tidak dapat dihapus.');
        }

        return $pendaftaran->delete();
    }

    private function validateVerificationStatus(string $status): void
    {
        $validStatuses = [
            StatusPendaftaranSeminarHasilKp::LOLOS_VERIFIKASI->value,
            StatusPendaftaranSeminarHasilKp::GAGAL_VERIFIKASI->value,
        ];

        if (! in_array($status, $validStatuses, true)) {
            throw new Exception('Status verifikasi tidak valid.');
        }
    }

    private function canInputNilai(KpCase $kpCase): bool
    {
        if ($kpCase->isFinalized()) {
            return false;
        }

        $seminar = $kpCase->relationLoaded('pendaftaranSeminarHasilKp')
            ? $kpCase->pendaftaranSeminarHasilKp
            : $kpCase->pendaftaranSeminarHasilKp()->first();

        return $seminar?->status === StatusPendaftaranSeminarHasilKp::LOLOS_VERIFIKASI;
    }
}
