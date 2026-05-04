<?php

namespace App\Http\Controllers;

use App\Enums\StatusBimbingan;
use App\Enums\StatusKp;
use App\Enums\StatusPendaftaranKp;
use App\Enums\StatusPendaftaranSeminarHasilKp;
use App\Enums\StatusPeriode;
use App\Enums\StatusSuratPermohonanKp;
use App\Models\Bimbingan;
use App\Models\Dosen;
use App\Models\KpCase;
use App\Models\LaporanKp;
use App\Models\Mahasiswa;
use App\Models\PendaftaranKp;
use App\Models\PendaftaranSeminarHasilKp;
use App\Models\Periode;
use App\Models\ProposalKp;
use App\Models\SuratPermohonanKp;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class DashboardController extends Controller
{
    private const ROLE_PAGE_MAP = [
        'mahasiswa' => 'Dashboard/Mahasiswa',
        'dosen' => 'Dashboard/Dosen',
        'koorpro' => 'Dashboard/Koorpro',
        'tendik' => 'Dashboard/Tendik',
    ];

    public function index(Request $request)
    {
        $user = $request->user();
        $props = ['user' => $user];

        // 1. Koorpro (Priority 1) - Can also be a Dosen
        if ($user->hasRole('koorpro')) {
            $props = array_merge($props, $this->buildKoorproDashboardData($user));
            if ($user->hasRole('dosen')) {
                $props['dosenData'] = $this->buildDosenDashboardData($user);
            }

            return Inertia::render('Dashboard/Koorpro', $props);
        }

        // 2. Tendik (Priority 2)
        if ($user->hasRole('tendik')) {
            $props = array_merge($props, $this->buildTendikDashboardData($user));

            return Inertia::render('Dashboard/Tendik', $props);
        }

        // 3. Dosen (Priority 3)
        if ($user->hasRole('dosen')) {
            $props = array_merge($props, $this->buildDosenDashboardData($user));

            return Inertia::render('Dashboard/Dosen', $props);
        }

        // 4. Mahasiswa (Priority 4)
        if ($user->hasRole('mahasiswa')) {
            $props = array_merge($props, $this->buildMahasiswaDashboardData($user));

            return Inertia::render('Dashboard/Mahasiswa', $props);
        }

        abort(403, 'Anda tidak memiliki akses ke dashboard ini.');
    }

    private function buildMahasiswaDashboardData(User $user): array
    {
        $mahasiswa = $user->mahasiswa;
        $activePeriode = Periode::aktif();

        $kpCase = null;
        if ($mahasiswa) {
            $queryBase = KpCase::with([
                'pendaftaranKp',
                'proposalKp',
                'laporanKp',
                'activeSuratPermohonanKp',
                'pendaftaranSeminarHasilKp',
                'penilaianPembimbingLapangan',
                'penilaianDosen',
                'periode',
            ])->where('mahasiswa_id', $mahasiswa->id);

            // 1. Coba cari di periode aktif
            if ($activePeriode) {
                $kpCase = (clone $queryBase)->where('periode_id', $activePeriode->id)->first();
            }

            if (! $kpCase) {
                // 2. Jika tidak ada di periode aktif, ambil yang terbaru secara keseluruhan
                $latestCase = (clone $queryBase)->latest()->first();

                // Case 1: Jika sudah lulus KP, tampilkan datanya sebagai riwayat sukses
                if ($latestCase && $latestCase->isLulusKp()) {
                    $kpCase = $latestCase;
                } else {
                    // Case 2: Jika belum lulus/gagal di periode lama, dan ada periode baru yang aktif,
                    // biarkan kpCase null (reset dashboard) agar bisa daftar baru.
                    if ($activePeriode) {
                        $kpCase = null;
                    } else {
                        // Jika tidak ada periode aktif sama sekali, tampilkan saja data terakhir sebagai history
                        $kpCase = $latestCase;
                    }
                }
            }
        }

        $statusKp = $kpCase?->status_kp ?? StatusKp::BELUM_KP;
        $pendaftaran = $kpCase?->pendaftaranKp;
        $proposal = $kpCase?->proposalKp;
        $laporan = $kpCase?->laporanKp;
        $surat = $kpCase?->activeSuratPermohonanKp;
        $seminar = $kpCase?->pendaftaranSeminarHasilKp;

        $pendaftaranDone = $pendaftaran?->status === StatusPendaftaranKp::LOLOS_VERIFIKASI;
        $penentuanPembimbingDone = (bool) ($kpCase?->hasDosen() && $kpCase?->isAssignmentPublished());
        $proposalApproved = (bool) $proposal?->isFullyApproved();
        $laporanApproved = (bool) $laporan?->isFullyApproved();
        $dokumenDone = $proposalApproved && $laporanApproved;
        $bimbinganDone = (bool) ($kpCase && $kpCase->bimbingans()->exists());
        $suratDone = $surat?->status === StatusSuratPermohonanKp::DITERIMA;
        $seminarDone = $seminar?->status === StatusPendaftaranSeminarHasilKp::LOLOS_VERIFIKASI;
        $penilaianDone = in_array($statusKp, [StatusKp::LULUS_KP, StatusKp::TIDAK_LULUS_KP], true);

        $stages = [
            [
                'title' => 'Pendaftaran KP',
                'description' => $this->statusPendaftaranLabel($pendaftaran),
                'done' => $pendaftaranDone,
            ],
            [
                'title' => 'Penentuan Pembimbing',
                'description' => $penentuanPembimbingDone ? 'Pembimbing sudah ditetapkan' : 'Menunggu publikasi pembimbing',
                'done' => $penentuanPembimbingDone,
            ],
            [
                'title' => 'Dokumen (Proposal & Laporan)',
                'description' => $this->dokumenProgressLabel($proposal, $laporan),
                'done' => $dokumenDone,
            ],
            [
                'title' => 'Bimbingan',
                'description' => $bimbinganDone ? 'Aktivitas bimbingan sudah berjalan' : 'Belum ada aktivitas bimbingan',
                'done' => $bimbinganDone,
            ],
            [
                'title' => 'Pengajuan Surat KP',
                'description' => $this->statusSuratLabel($surat),
                'done' => $suratDone,
            ],
            [
                'title' => 'Seminar Hasil KP',
                'description' => $this->statusSeminarLabel($seminar),
                'done' => $seminarDone,
            ],
            [
                'title' => 'Penilaian',
                'description' => $statusKp->label(),
                'done' => $penilaianDone,
            ],
        ];

        $currentFound = false;
        $timeline = array_map(function (array $stage) use (&$currentFound) {
            if ($stage['done']) {
                $state = 'completed';
            } elseif (! $currentFound) {
                $state = 'current';
                $currentFound = true;
            } else {
                $state = 'pending';
            }

            return [
                'title' => $stage['title'],
                'description' => $stage['description'],
                'state' => $state,
            ];
        }, $stages);

        return [
            'mahasiswaSummary' => [
                'nim' => $mahasiswa?->nim ?? '-',
                'statusKp' => [
                    'value' => $statusKp->value,
                    'label' => $statusKp->label(),
                    'color' => $statusKp->color(),
                ],
            ],
            'documentStatuses' => [
                'pendaftaran' => [
                    'title' => 'Pendaftaran KP',
                    'label' => $this->statusPendaftaranLabel($pendaftaran),
                    'color' => $this->statusPendaftaranColor($pendaftaran),
                    'icon' => 'hi-solid-document-text',
                ],
                'surat' => [
                    'title' => 'Surat Permohonan KP',
                    'label' => $this->statusSuratLabel($surat),
                    'color' => $this->statusSuratColor($surat),
                    'icon' => 'hi-solid-mail',
                ],
                'seminar' => [
                    'title' => 'Seminar Hasil KP',
                    'label' => $this->statusSeminarLabel($seminar),
                    'color' => $this->statusSeminarColor($seminar),
                    'icon' => 'hi-solid-presentation-chart-bar',
                ],
                'proposal' => [
                    'title' => 'Proposal KP',
                    'label' => $this->proposalLaporanLabel($proposal?->status_dosen, $proposal?->status_koorpro),
                    'color' => $this->proposalLaporanColor($proposal?->status_dosen, $proposal?->status_koorpro),
                    'icon' => 'hi-solid-academic-cap',
                ],
                'laporan' => [
                    'title' => 'Laporan KP',
                    'label' => $this->proposalLaporanLabel($laporan?->status_dosen, $laporan?->status_koorpro),
                    'color' => $this->proposalLaporanColor($laporan?->status_dosen, $laporan?->status_koorpro),
                    'icon' => 'hi-solid-book-open',
                ],
            ],
            'timeline' => $timeline,
            'activePeriode' => [
                'label' => $activePeriode?->nama_periode ?? 'Belum ada periode aktif',
                'status' => $activePeriode?->status_periode?->label() ?? StatusPeriode::NONAKTIF->label(),
                'color' => $activePeriode?->status_periode === StatusPeriode::AKTIF ? 'success' : 'warning',
            ],
        ];
    }

    private function buildDosenDashboardData(User $user): array
    {
        $dosen = $user->dosen;
        $activePeriode = Periode::aktif();

        if (! $dosen) {
            return [
                'activePeriode' => [
                    'label' => $activePeriode?->nama_periode ?? 'Belum ada periode aktif',
                    'status' => $activePeriode?->status_periode?->label() ?? StatusPeriode::NONAKTIF->label(),
                    'color' => $activePeriode?->status_periode === StatusPeriode::AKTIF ? 'success' : 'warning',
                ],
                'stats' => null,
                'pendingTasks' => null,
            ];
        }

        // Base query for students supervised by this dosen in active periode
        $baseQuery = KpCase::where('dosen_id', $dosen->id);
        if ($activePeriode) {
            $baseQuery->where('periode_id', $activePeriode->id);
        }

        $kpCaseIds = (clone $baseQuery)->pluck('id');

        // 1. Statistik Bimbingan (Pie Chart)
        $students = (clone $baseQuery)->with(['proposalKp', 'laporanKp', 'pendaftaranSeminarHasilKp'])->get();

        $statsBimbingan = [
            'proposal' => 0,
            'laporan' => 0,
            'seminar' => 0,
        ];

        foreach ($students as $student) {
            if ($student->pendaftaranSeminarHasilKp?->status === StatusPendaftaranSeminarHasilKp::LOLOS_VERIFIKASI) {
                $statsBimbingan['seminar']++;
            } elseif ($student->laporanKp) {
                $statsBimbingan['laporan']++;
            } elseif ($student->proposalKp) {
                $statsBimbingan['proposal']++;
            }
        }

        // 2. Trend Aktivitas Bimbingan Mingguan (Line Chart)
        // Frequency of bimbingans in the last 8 weeks
        $weeklyBimbingan = Bimbingan::whereIn('kp_case_id', $kpCaseIds)
            ->where('tanggal_bimbingan', '>=', now()->subWeeks(8))
            ->select(
                DB::raw("DATE_FORMAT(tanggal_bimbingan, '%x-%v') as week_key"),
                DB::raw("DATE_FORMAT(DATE_SUB(tanggal_bimbingan, INTERVAL WEEKDAY(tanggal_bimbingan) DAY), '%d %b') as week_label"),
                DB::raw('count(*) as count')
            )
            ->groupBy('week_key', 'week_label')
            ->orderBy('week_key')
            ->get();

        // 3. Status Kelengkapan Penilaian (Donut Chart)
        $penilaianStats = [
            'sudah' => 0,
            'menunggu_seminar' => 0,
            'siap' => 0,
        ];

        foreach ($students as $student) {
            if ($student->penilaianDosen) {
                $penilaianStats['sudah']++;
            } else {
                if ($student->pendaftaranSeminarHasilKp?->status === StatusPendaftaranSeminarHasilKp::LOLOS_VERIFIKASI) {
                    $penilaianStats['siap']++;
                } else {
                    $penilaianStats['menunggu_seminar']++;
                }
            }
        }

        // Antrean Verifikasi (Pending Tasks)
        $pendingProposals = ProposalKp::whereIn('kp_case_id', $kpCaseIds)
            ->where('status_dosen', 'pending')
            ->count();

        $pendingLaporans = LaporanKp::whereIn('kp_case_id', $kpCaseIds)
            ->where('status_dosen', 'pending')
            ->count();

        $pendingBimbingans = Bimbingan::whereIn('kp_case_id', $kpCaseIds)
            ->where('status', StatusBimbingan::MENUNGGU_PERSETUJUAN)
            ->count();

        return [
            'activePeriode' => [
                'label' => $activePeriode?->nama_periode ?? 'Belum ada periode aktif',
                'status' => $activePeriode?->status_periode?->label() ?? StatusPeriode::NONAKTIF->label(),
                'color' => $activePeriode?->status_periode === StatusPeriode::AKTIF ? 'success' : 'warning',
            ],
            'stats' => [
                'bimbinganPie' => [
                    'labels' => ['Proposal', 'Laporan', 'Seminar'],
                    'series' => [$statsBimbingan['proposal'], $statsBimbingan['laporan'], $statsBimbingan['seminar']],
                ],
                'weeklyTrend' => [
                    'labels' => $weeklyBimbingan->pluck('week_label')->toArray(),
                    'series' => [
                        [
                            'name' => 'Frekuensi Bimbingan',
                            'data' => $weeklyBimbingan->pluck('count')->toArray(),
                        ],
                    ],
                ],
                'penilaianDonut' => [
                    'labels' => ['Sudah Dinilai', 'Menunggu Seminar', 'Siap Dinilai'],
                    'series' => [$penilaianStats['sudah'], $penilaianStats['menunggu_seminar'], $penilaianStats['siap']],
                ],
            ],
            'pendingTasks' => [
                'proposals' => $pendingProposals,
                'laporans' => $pendingLaporans,
                'bimbingans' => $pendingBimbingans,
                'assessments' => $penilaianStats['siap'],
            ],
        ];
    }

    private function buildKoorproDashboardData(User $user): array
    {
        $activePeriode = Periode::aktif();

        // 1. Tugas Kritikal (Urgent Actions)
        // Mahasiswa belum mendapatkan pembimbing (pendaftaran sudah lolos verifikasi tapi dosen_id null)
        $noSupervisors = KpCase::whereNull('dosen_id')
            ->whereHas('pendaftaranKp', function ($q) {
                $q->where('status', StatusPendaftaranKp::LOLOS_VERIFIKASI);
            })
            ->when($activePeriode, fn ($q) => $q->where('periode_id', $activePeriode->id))
            ->count();

        // Dokumen menunggu validasi Koorpro (Dosen sudah approve)
        $pendingProposals = ProposalKp::where('status_dosen', 'approved')
            ->where('status_koorpro', 'pending')
            ->count();

        $pendingLaporans = LaporanKp::where('status_dosen', 'approved')
            ->where('status_koorpro', 'pending')
            ->count();

        // 2. Data Master Ringkas
        $totalDosen = Dosen::count();
        $activeMahasiswa = Mahasiswa::whereHas('kpCases', function ($q) use ($activePeriode) {
            if ($activePeriode) {
                $q->where('periode_id', $activePeriode->id);
            }
        })->count();

        return [
            'activePeriode' => [
                'label' => $activePeriode?->nama_periode ?? 'Belum ada periode aktif',
                'status' => $activePeriode?->status_periode?->label() ?? StatusPeriode::NONAKTIF->label(),
                'color' => $activePeriode?->status_periode === StatusPeriode::AKTIF ? 'success' : 'warning',
            ],
            'criticalTasks' => [
                'noSupervisors' => $noSupervisors,
                'pendingValidations' => $pendingProposals + $pendingLaporans,
            ],
            'masterData' => [
                'totalDosen' => $totalDosen,
                'activeMahasiswa' => $activeMahasiswa,
            ],
        ];
    }

    private function buildTendikDashboardData(User $user): array
    {
        $activePeriode = Periode::aktif();

        // 1. Antrean Administrasi (Pending Queue)
        $pendingPendaftaran = PendaftaranKp::where('status', StatusPendaftaranKp::MENUNGGU_VERIFIKASI)->count();
        $pendingSurat = SuratPermohonanKp::where('status', StatusSuratPermohonanKp::MENUNGGU_VERIFIKASI)->count();
        $pendingSeminar = PendaftaranSeminarHasilKp::where('status', StatusPendaftaranSeminarHasilKp::MENUNGGU_VERIFIKASI)->count();

        // 2. Finalisasi Berita Acara
        // Mahasiswa yang nilainya sudah lengkap (Dosen & Lapangan) tapi belum difinalisasi
        $finalizationReady = KpCase::where('status_kp', StatusKp::BELUM_KP)
            ->whereHas('penilaianDosen')
            ->whereHas('penilaianPembimbingLapangan')
            ->where('is_finalized', false)
            ->when($activePeriode, fn ($q) => $q->where('periode_id', $activePeriode->id))
            ->count();

        return [
            'activePeriode' => [
                'label' => $activePeriode?->nama_periode ?? 'Belum ada periode aktif',
                'status' => $activePeriode?->status_periode?->label() ?? StatusPeriode::NONAKTIF->label(),
                'color' => $activePeriode?->status_periode === StatusPeriode::AKTIF ? 'success' : 'warning',
            ],
            'adminQueue' => [
                'pendaftaran' => $pendingPendaftaran,
                'surat' => $pendingSurat,
                'seminar' => $pendingSeminar,
            ],
            'finalizationReady' => $finalizationReady,
        ];
    }

    private function statusPendaftaranLabel(mixed $pendaftaran): string
    {
        return $pendaftaran?->status?->label() ?? 'Belum Diajukan';
    }

    private function statusPendaftaranColor(mixed $pendaftaran): string
    {
        return $pendaftaran?->status?->color() ?? 'neutral';
    }

    private function statusSeminarLabel(mixed $seminar): string
    {
        return $seminar?->status?->label() ?? 'Belum Diajukan';
    }

    private function statusSeminarColor(mixed $seminar): string
    {
        return $seminar?->status?->color() ?? 'neutral';
    }

    private function statusSuratLabel(mixed $surat): string
    {
        return $surat?->status?->label() ?? 'Belum Diajukan';
    }

    private function statusSuratColor(mixed $surat): string
    {
        return $surat?->status?->color() ?? 'neutral';
    }

    private function proposalLaporanLabel(?string $statusDosen, ?string $statusKoorpro): string
    {
        if (! $statusDosen && ! $statusKoorpro) {
            return 'Belum Diajukan';
        }

        if ($statusDosen === 'rejected' || $statusKoorpro === 'rejected') {
            return 'Perlu Revisi';
        }

        if ($statusDosen === 'approved' && $statusKoorpro === 'approved') {
            return 'Disetujui';
        }

        return 'Menunggu Persetujuan';
    }

    private function proposalLaporanColor(?string $statusDosen, ?string $statusKoorpro): string
    {
        if (! $statusDosen && ! $statusKoorpro) {
            return 'neutral';
        }

        if ($statusDosen === 'rejected' || $statusKoorpro === 'rejected') {
            return 'danger';
        }

        if ($statusDosen === 'approved' && $statusKoorpro === 'approved') {
            return 'success';
        }

        return 'warning';
    }

    private function dokumenProgressLabel(mixed $proposal, mixed $laporan): string
    {
        $proposalDone = (bool) $proposal?->isFullyApproved();
        $laporanDone = (bool) $laporan?->isFullyApproved();

        if ($proposalDone && $laporanDone) {
            return 'Proposal & Laporan sudah disetujui';
        }

        if ($proposal || $laporan) {
            return 'Sebagian dokumen sedang diproses';
        }

        return 'Belum ada pengajuan dokumen';
    }
}
