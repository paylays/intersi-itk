<?php

namespace App\Http\Controllers\Pengajuan;

use App\Http\Controllers\Controller;
use App\Http\Requests\Pengajuan\StorePendaftaranSeminarHasilKpRequest;
use App\Http\Requests\Pengajuan\UpdatePendaftaranSeminarHasilKpRequest;
use App\Http\Resources\KpCaseResource;
use App\Http\Resources\Pengajuan\PendaftaranSeminarHasilKpResource;
use App\Models\PendaftaranSeminarHasilKp;
use App\Services\Notification\KpActivityService;
use App\Services\Pengajuan\PendaftaranSeminarHasilKpService;
use App\Traits\ServesStorageFiles;
use Exception;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class PendaftaranSeminarHasilKpController extends Controller
{
    use ServesStorageFiles;

    public function __construct(
        protected PendaftaranSeminarHasilKpService $service,
        protected KpActivityService $activityService
    ) {
        $this->authorizeResource(PendaftaranSeminarHasilKp::class, 'pendaftaranSeminarHasilKp');
    }

    public function index(): Response
    {
        $mahasiswa = $this->mahasiswa();

        $jadwalInfo = $this->service->getJadwalActive();
        $activePeriode = $jadwalInfo['periode'] ?? null;

        $kpCase = $this->service->getActiveKpCase($mahasiswa->id, $activePeriode?->id);
        $pendaftaran = null;

        if ($kpCase) {
            $pendaftaran = $kpCase->pendaftaranSeminarHasilKp()
                ->where('is_active', true)
                ->latest()
                ->first();
        }

        $laporanKp = $kpCase?->laporanKp;
        $penilaian = $kpCase?->penilaianPembimbingLapangan;
        $hasKonversiMagang = $this->service->hasKonversiMagang($mahasiswa->id);

        return Inertia::render('Pendaftaran/PendaftaranSeminarHasilKp/Index', [
            'jadwalInfo' => $jadwalInfo,
            'kpCase' => $kpCase ? KpCaseResource::make($kpCase)->resolve() : null,
            'pendaftaran' => $pendaftaran ? PendaftaranSeminarHasilKpResource::make($pendaftaran)->resolve() : null,
            'mahasiswa' => $mahasiswa,
            'canRegister' => ! $hasKonversiMagang && $jadwalInfo['status'] && $kpCase && (! $pendaftaran || $pendaftaran->canBeEdited()),
            'canEdit' => $pendaftaran ? $pendaftaran->canBeEdited() : false,
            'hasLulusKp' => $this->service->hasGraduatedKp($mahasiswa->id),
            'kpActivities' => $this->activityService->getKpActivitiesByMahasiswa($mahasiswa->id, ['verifikasi_laporan', 'pendaftaran_seminar_hasil_kp']),
            'laporan' => $laporanKp,
            'laporanStatus' => $this->service->getLaporanStatus($laporanKp),
            'isLaporanApproved' => $laporanKp?->isFullyApproved() ?? false,
            'isFormKp004Available' => $laporanKp?->isFullyApproved() ?? false,
            'nilaiLaporanKp' => $penilaian?->nilai_laporan_kp,
            'nilaiKinerja' => $penilaian?->nilai_kinerja,
        ]);
    }

    public function store(StorePendaftaranSeminarHasilKpRequest $request): RedirectResponse
    {
        try {
            $this->service->createPendaftaran(
                $request->validated(),
                $request->allFiles(),
                $this->mahasiswa()->id
            );

            return back()->with('success', 'Pendaftaran Seminar Hasil KP berhasil diajukan. Menunggu verifikasi oleh Tendik FSTI.');
        } catch (Exception $e) {
            return back()->with('error', 'Gagal mengajukan Pendaftaran Seminar Hasil KP: '.$e->getMessage());
        }
    }

    public function update(
        UpdatePendaftaranSeminarHasilKpRequest $request,
        PendaftaranSeminarHasilKp $pendaftaranSeminarHasilKp
    ): RedirectResponse {
        try {
            $this->service->updatePendaftaran(
                $pendaftaranSeminarHasilKp,
                $request->validated(),
                $request->allFiles(),
                $this->mahasiswa()->id
            );

            return back()->with('success', 'Perbaikan pendaftaran Seminar Hasil KP berhasil diajukan. Menunggu verifikasi oleh Tendik FSTI.');
        } catch (Exception $e) {
            return back()->with('error', 'Gagal memperbarui Pendaftaran Seminar Hasil KP: '.$e->getMessage());
        }
    }

    public function viewFile(PendaftaranSeminarHasilKp $pendaftaranSeminarHasilKp, string $type)
    {
        $mahasiswa = $this->mahasiswa();

        if ($pendaftaranSeminarHasilKp->kpCase->mahasiswa_id !== $mahasiswa->id) {
            abort(403);
        }

        return $this->serveFile($pendaftaranSeminarHasilKp->getFilePathMap(), $type);
    }
}
