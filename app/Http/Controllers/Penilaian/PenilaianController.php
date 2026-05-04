<?php

namespace App\Http\Controllers\Penilaian;

use App\Enums\StatusKp;
use App\Enums\StatusPendaftaranSeminarHasilKp;
use App\Http\Controllers\Controller;
use App\Http\Resources\Master\DosenResource;
use App\Http\Resources\Master\MahasiswaResource;
use App\Http\Resources\Penilaian\PenilaianDosenResource;
use App\Http\Resources\Penilaian\PenilaianPembimbingLapanganResource;
use App\Http\Resources\Periode\PeriodeResource;
use App\Models\Dosen;
use App\Models\KpCase;
use App\Models\Periode;
use App\Services\Penilaian\KpFinalizationService;
use Exception;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class PenilaianController extends Controller
{
    public function __construct(
        protected KpFinalizationService $finalizationService
    ) {}

    public function dashboard(Request $request): Response
    {
        $filters = [
            'search' => $request->string('search')->toString(),
            'kelengkapan' => $request->string('kelengkapan')->toString(),
            'status_kp' => $request->string('status_kp')->toString(),
            'periode_id' => $request->integer('periode_id'),
        ];

        // Fetch all periods for the dropdown
        $periodes = Periode::orderByDesc('tahun_akademik')
            ->orderByDesc('semester')
            ->get();

        // Default to active period if no specific ID is provided
        $activePeriode = $periodes->where('is_active', true)->first();
        if (! $filters['periode_id'] && $activePeriode) {
            $filters['periode_id'] = $activePeriode->id;
        }

        $baseQuery = KpCase::query()
            ->with([
                'mahasiswa.user',
                'dosen.user',
                'periode',
                'penilaianDosen',
                'penilaianPembimbingLapangan',
                'pendaftaranSeminarHasilKp',
                'finalPengajuanMitra',
            ])
            ->whereHas('pendaftaranSeminarHasilKp', function ($query) {
                $query->where('status', StatusPendaftaranSeminarHasilKp::LOLOS_VERIFIKASI->value);
            });

        $this->applyDashboardFilters($baseQuery, $filters);

        $summaryQuery = clone $baseQuery;

        $kpCases = $baseQuery
            ->orderByDesc('updated_at')
            ->paginate(12)
            ->withQueryString();

        $rows = collect($kpCases->items())
            ->map(fn (KpCase $kpCase) => $this->buildDashboardRow($kpCase))
            ->values()
            ->all();

        $kpCases->setCollection(collect($rows));

        $summaryStats = [
            'total' => (clone $summaryQuery)->count(),
            'siap_finalisasi' => (clone $summaryQuery)
                ->where('is_finalized', false)
                ->whereHas('penilaianDosen', fn ($query) => $query->whereNotNull('nilai_laporan_kp')->whereNotNull('nilai_poster')->whereNotNull('nilai_presentasi'))
                ->whereHas('penilaianPembimbingLapangan', fn ($query) => $query->whereNotNull('nilai_laporan_kp')->whereNotNull('nilai_kinerja'))
                ->count(),
            'menunggu_dosen' => (clone $summaryQuery)
                ->where(function ($query) {
                    $query->whereDoesntHave('penilaianDosen')
                        ->orWhereHas('penilaianDosen', fn ($penilaianDosen) => $penilaianDosen->whereNull('nilai_laporan_kp')->orWhereNull('nilai_poster')->orWhereNull('nilai_presentasi'));
                })
                ->count(),
            'menunggu_pembimbing_lapangan' => (clone $summaryQuery)
                ->where(function ($query) {
                    $query->whereDoesntHave('penilaianPembimbingLapangan')
                        ->orWhereHas('penilaianPembimbingLapangan', fn ($penilaianPembimbingLapangan) => $penilaianPembimbingLapangan->whereNull('nilai_laporan_kp')->orWhereNull('nilai_kinerja'));
                })
                ->count(),
            'lulus' => (clone $summaryQuery)
                ->where('status_kp', StatusKp::LULUS_KP->value)
                ->count(),
            'tidak_lulus' => (clone $summaryQuery)
                ->where('status_kp', StatusKp::TIDAK_LULUS_KP->value)
                ->count(),
        ];

        return Inertia::render('Penilaian/Index', [
            'kpCases' => $kpCases,
            'dosens' => Dosen::query()
                ->orderBy('nama_dosen')
                ->get(['id', 'nama_dosen', 'nip']),
            'periodes' => PeriodeResource::collection($periodes)->resolve(),
            'selectedPeriodeId' => (int) $filters['periode_id'],
            'filters' => $filters,
            'summaryStats' => $summaryStats,
        ]);
    }

    public function finalizeStatus(KpCase $kpCase): RedirectResponse
    {
        try {
            $this->finalizationService->finalize($kpCase->id);

            return back()->with('success', 'Nilai KP berhasil difinalisasi.');
        } catch (Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function unfinalizeStatus(KpCase $kpCase): RedirectResponse
    {
        try {
            $this->finalizationService->unfinalize($kpCase->id);

            return back()->with('success', 'Finalisasi nilai KP berhasil dibatalkan.');
        } catch (Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function index(KpCase $kpCase): Response
    {
        $kpCase->load(['mahasiswa.user', 'dosen.user', 'periode', 'penilaianDosen', 'penilaianPembimbingLapangan', 'pendaftaranSeminarHasilKp']);

        return Inertia::render('Penilaian/Index', [
            'kpCaseId' => $kpCase->id,
            'isFinalized' => $kpCase->isFinalized(),
            'mahasiswa' => MahasiswaResource::make($kpCase->mahasiswa)->resolve(),
            'dosen' => DosenResource::make($kpCase->dosen)->resolve(),
            'periode' => PeriodeResource::make($kpCase->periode)->resolve(),
            'pendaftaranSeminarHasilKp' => $kpCase->pendaftaranSeminarHasilKp,
            'penilaianDosen' => $kpCase->penilaianDosen ? PenilaianDosenResource::make($kpCase->penilaianDosen)->resolve() : null,
            'penilaianPembimbingLapangan' => $kpCase->penilaianPembimbingLapangan ? PenilaianPembimbingLapanganResource::make($kpCase->penilaianPembimbingLapangan)->resolve() : null,
        ]);
    }

    private function applyDashboardFilters($query, array $filters): void
    {
        $query->when($filters['search'] ?? null, function ($query, $search) {
            $query->where(function ($subQuery) use ($search) {
                $term = '%'.$search.'%';

                $subQuery->whereHas('mahasiswa', function ($mahasiswaQuery) use ($term) {
                    $mahasiswaQuery->where('nama', 'like', $term)
                        ->orWhere('nim', 'like', $term);
                })->orWhereHas('dosen', function ($dosenQuery) use ($term) {
                    $dosenQuery->where('nama_dosen', 'like', $term)
                        ->orWhere('nip', 'like', $term);
                })->orWhereHas('pendaftaranSeminarHasilKp', function ($seminarQuery) use ($term) {
                    $seminarQuery->where('judul_kp', 'like', $term);
                })->orWhereHas('periode', function ($periodeQuery) use ($term) {
                    $periodeQuery->where('semester', 'like', $term)
                        ->orWhere('tahun_akademik', 'like', $term);
                });
            });
        });

        // Filter by selected period_id
        $query->when($filters['periode_id'] ?? null, function ($query, $periodeId) {
            $query->where('periode_id', $periodeId);
        });

        $query->when($filters['status_kp'] ?? null, function ($query, $statusKp) {
            if ($statusKp !== '') {
                $query->where('status_kp', $statusKp);
            }
        });

        $query->when($filters['kelengkapan'] ?? null, function ($query, $kelengkapan) {
            if ($kelengkapan === 'siap_finalisasi') {
                $query->where('is_finalized', false)
                    ->whereHas('penilaianDosen', fn ($penilaianDosen) => $penilaianDosen->whereNotNull('nilai_laporan_kp')->whereNotNull('nilai_poster')->whereNotNull('nilai_presentasi'))
                    ->whereHas('penilaianPembimbingLapangan', fn ($penilaianPembimbingLapangan) => $penilaianPembimbingLapangan->whereNotNull('nilai_laporan_kp')->whereNotNull('nilai_kinerja'));

                return;
            }

            if ($kelengkapan === 'menunggu_dosen') {
                $query->where(function ($subQuery) {
                    $subQuery->whereDoesntHave('penilaianDosen')
                        ->orWhereHas('penilaianDosen', fn ($penilaianDosen) => $penilaianDosen->whereNull('nilai_laporan_kp')->orWhereNull('nilai_poster')->orWhereNull('nilai_presentasi'));
                });

                return;
            }

            if ($kelengkapan === 'menunggu_pembimbing_lapangan') {
                $query->where(function ($subQuery) {
                    $subQuery->whereDoesntHave('penilaianPembimbingLapangan')
                        ->orWhereHas('penilaianPembimbingLapangan', fn ($penilaianPembimbingLapangan) => $penilaianPembimbingLapangan->whereNull('nilai_laporan_kp')->orWhereNull('nilai_kinerja'));
                });

                return;
            }
        });
    }

    private function buildDashboardRow(KpCase $kpCase): array
    {
        $penilaianDosen = $kpCase->penilaianDosen;
        $penilaianPembimbingLapangan = $kpCase->penilaianPembimbingLapangan;

        $nilaiAkhirDosen = $penilaianDosen?->nilai_akhir_dosen;
        $nilaiAkhirPembimbingLapangan = $penilaianPembimbingLapangan?->nilai_akhir_pembimbing_lapangan;

        $previewNilaiAkhirKp = $this->finalizationService->calculateFinalScore($kpCase);
        $nilaiAkhirKp = $kpCase->isFinalized()
            ? $kpCase->nilai_akhir_kp
            : $previewNilaiAkhirKp;
        $rekomendasiStatus = $nilaiAkhirKp === null
            ? null
            : $kpCase->resolveStatusKpFromFinalScore($nilaiAkhirKp);

        return [
            'id' => $kpCase->id,
            'mahasiswa' => [
                'nama' => $kpCase->mahasiswa?->nama,
                'nim' => $kpCase->mahasiswa?->nim,
                'email' => $kpCase->mahasiswa?->user?->email,
                'user' => [
                    'id' => $kpCase->mahasiswa?->user?->id,
                    'name' => $kpCase->mahasiswa?->nama,
                    'email' => $kpCase->mahasiswa?->user?->email,
                    'photo' => $kpCase->mahasiswa?->user?->photo,
                ],
            ],
            'dosen' => $kpCase->dosen
                ? [
                    'id' => $kpCase->dosen->id,
                    'nama_dosen' => $kpCase->dosen->nama_dosen,
                    'nip' => $kpCase->dosen->nip,
                ]
                : null,
            'mitra' => [
                'nama' => $kpCase->finalPengajuanMitra?->nama_mitra ?? 'Belum Ditentukan',
                'alamat' => $kpCase->finalPengajuanMitra?->alamat_mitra,
            ],
            'periode' => [
                'semester' => $kpCase->periode?->semester,
                'tahun_akademik' => $kpCase->periode?->tahun_akademik,
            ],
            'judul_kp' => $kpCase->pendaftaranSeminarHasilKp?->judul_kp,
            'status_kp' => $kpCase->status_kp?->value,
            'status_kp_label' => $kpCase->status_kp?->label(),
            'status_kp_color' => $kpCase->status_kp?->color(),
            'penilaian_dosen' => [
                'id' => $penilaianDosen?->id,
                'complete' => (bool) ($penilaianDosen?->isComplete()),
                'nilai_akhir' => $nilaiAkhirDosen,
                'nilai_laporan_kp' => $penilaianDosen?->nilai_laporan_kp,
                'nilai_poster' => $penilaianDosen?->nilai_poster,
                'nilai_presentasi' => $penilaianDosen?->nilai_presentasi,
            ],
            'penilaian_pembimbing_lapangan' => [
                'id' => $penilaianPembimbingLapangan?->id,
                'complete' => (bool) ($penilaianPembimbingLapangan?->isComplete()),
                'nilai_akhir' => $nilaiAkhirPembimbingLapangan,
                'nilai_laporan_kp' => $penilaianPembimbingLapangan?->nilai_laporan_kp,
                'nilai_kinerja' => $penilaianPembimbingLapangan?->nilai_kinerja,
            ],
            'pendaftaran_seminar_hasil_kp' => [
                'id' => $kpCase->pendaftaranSeminarHasilKp?->id,
                'form_kp003_path' => $kpCase->pendaftaranSeminarHasilKp?->form_kp003_path,
            ],
            'nilai_akhir_kp' => $nilaiAkhirKp,
            'is_finalized' => $kpCase->isFinalized(),
            'rekomendasi_status' => $rekomendasiStatus?->value,
            'rekomendasi_status_label' => $rekomendasiStatus?->label(),
            'rekomendasi_status_color' => $rekomendasiStatus?->color(),
            'can_finalize' => ! $kpCase->isFinalized() && $previewNilaiAkhirKp !== null,
        ];
    }
}
