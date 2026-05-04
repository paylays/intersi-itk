<?php

namespace App\Http\Controllers\Pengajuan;

use App\Http\Controllers\Controller;
use App\Http\Requests\Pengajuan\StorePendaftaranKpRequest;
use App\Http\Resources\KpCaseResource;
use App\Http\Resources\Pengajuan\PendaftaranKpResource;
use App\Models\PendaftaranKp;
use App\Models\PengajuanMitraKp;
use App\Services\Notification\KpActivityService;
use App\Services\Pengajuan\PendaftaranKpService;
use Exception;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class PendaftaranKpController extends Controller
{
    public function __construct(
        protected PendaftaranKpService $service,
        protected KpActivityService $activityService
    ) {
        $this->authorizeResource(PendaftaranKp::class, 'pendaftaranKp');
    }

    public function index(): Response|RedirectResponse
    {
        $mahasiswa = $this->mahasiswa();

        $jadwalInfo = $this->service->getJadwalActive();
        $activePeriode = $jadwalInfo['periode'] ?? null;

        $kpCase = $this->service->getActiveKpCase($mahasiswa->id, $activePeriode?->id);
        $pendaftaran = $kpCase ? $kpCase->pendaftaranKp : null;

        return Inertia::render('Pendaftaran/PendaftaranKp/Index', [
            'jadwalInfo' => $jadwalInfo,
            'kpCase' => $kpCase ? KpCaseResource::make($kpCase)->resolve() : null,
            'pendaftaran' => $pendaftaran ? PendaftaranKpResource::make($pendaftaran)->resolve() : null,
            'mahasiswa' => $mahasiswa,
            'canRegister' => $jadwalInfo['status'] && ($activePeriode ? $mahasiswa->canRegisterKp($activePeriode->id) : false),
            'canEdit' => $pendaftaran ? $pendaftaran->canBeEdited() : false,
            'hasLulusKp' => $this->service->hasGraduatedKp($mahasiswa->id),
            'kpActivities' => $this->activityService->getKpActivitiesByMahasiswa($mahasiswa->id, ['pendaftaran_kp', 'penentuan_pembimbing']),
        ]);
    }

    public function store(StorePendaftaranKpRequest $request): RedirectResponse
    {
        try {
            $mahasiswa = $this->mahasiswa();

            $this->service->createPendaftaran(
                $request->validated(),
                $mahasiswa->id
            );

            return back()->with('success', 'Pendaftaran KP berhasil diajukan. Menunggu verifikasi oleh Tendik FSTI.');

        } catch (Exception $e) {
            return back()->with('error', 'Gagal mengajukan Pendaftaran KP: '.$e->getMessage());
        }
    }

    public function update(StorePendaftaranKpRequest $request, PendaftaranKp $pendaftaran): RedirectResponse
    {
        try {
            $this->service->updatePendaftaran($pendaftaran, $request->validated());

            return back()->with('success', 'Pendaftaran KP berhasil diperbaharui. Menunggu verifikasi oleh Tendik FSTI.');

        } catch (Exception $e) {
            return back()->with('error', 'Gagal memperbaharui Pendaftaran KP: '.$e->getMessage());
        }
    }

    public function searchMitra(Request $request)
    {
        $query = $request->input('q', '');

        if (empty($query)) {
            return response()->json([]);
        }

        $mitraList = PengajuanMitraKp::select('nama_mitra', 'alamat_mitra')
            ->where('nama_mitra', 'like', "%{$query}%")
            ->distinct()
            ->limit(10)
            ->get();

        return response()->json($mitraList);
    }
}
