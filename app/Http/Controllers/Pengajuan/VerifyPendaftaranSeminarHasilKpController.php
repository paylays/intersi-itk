<?php

namespace App\Http\Controllers\Pengajuan;

use App\Http\Controllers\Controller;
use App\Http\Requests\Pengajuan\VerifyPendaftaranSeminarHasilKpRequest;
use App\Models\PendaftaranSeminarHasilKp;
use App\Services\Notification\KpActivityService;
use App\Services\Pengajuan\VerifyPendaftaranSeminarHasilKpService;
use App\Traits\ServesStorageFiles;
use Exception;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class VerifyPendaftaranSeminarHasilKpController extends Controller
{
    use ServesStorageFiles;

    public function __construct(
        protected VerifyPendaftaranSeminarHasilKpService $service,
        protected KpActivityService $activityService
    ) {
        $this->authorizeResource(PendaftaranSeminarHasilKp::class, 'pendaftaranSeminarHasilKp');
    }

    public function index(Request $request): Response
    {
        $filters = $request->only(['search', 'status', 'semester', 'tahun_akademik']);
        $selectedKpCaseId = $request->query('kp_case_id');

        $pendaftarans = $this->service->getPendaftaranList($filters, 10);
        $periodes = $this->service->getAllPeriodes();
        $summaryStats = $this->service->getSummaryStats();

        $kpActivities = [];
        if ($selectedKpCaseId) {
            $kpActivities = $this->activityService->getKpActivities((int) $selectedKpCaseId);
        }

        return Inertia::render('Pendaftaran/PendaftaranSeminarHasilKp/VerifyPendaftaranSeminarHasilKp/Index', [
            'pendaftarans' => $pendaftarans,
            'filters' => $filters,
            'periodes' => $periodes,
            'summaryStats' => $summaryStats,
            'kpActivities' => $kpActivities,
            'selectedKpCaseId' => $selectedKpCaseId ? (int) $selectedKpCaseId : null,
        ]);
    }

    public function verify(VerifyPendaftaranSeminarHasilKpRequest $request, PendaftaranSeminarHasilKp $pendaftaranSeminarHasilKp)
    {
        $this->authorize('verify', $pendaftaranSeminarHasilKp);

        try {
            $this->service->verifyPendaftaran(
                $pendaftaranSeminarHasilKp,
                $request->status,
                $request->catatan_penolakan
            );

            return back()->with('success', 'Status pendaftaran seminar hasil berhasil diperbarui.');
        } catch (Exception $e) {
            return back()->with('error', 'Gagal memverifikasi: '.$e->getMessage());
        }
    }

    public function destroy(PendaftaranSeminarHasilKp $pendaftaranSeminarHasilKp)
    {
        try {
            $this->service->deletePendaftaran($pendaftaranSeminarHasilKp);

            return back()
                ->with('success', 'Pendaftaran berhasil dihapus.');
        } catch (Exception $e) {
            return back()
                ->with('error', 'Gagal menghapus: '.$e->getMessage());
        }
    }

    public function indexDosen(Request $request): Response
    {
        $this->authorize('viewAny', PendaftaranSeminarHasilKp::class);

        $dosen = $this->dosen();

        $periodeId = $this->service->resolvePeriodeId($request->integer('periode_id'));
        $selectedKpCaseId = $request->integer('kp_case_id');

        $mahasiswaSeminarHasil = $this->service->getMahasiswaSeminarHasil(
            dosen: $dosen,
            periodeId: $periodeId,
            search: $request->string('search')->value(),
            perPage: 10
        );

        if (! $selectedKpCaseId && $mahasiswaSeminarHasil->total() > 0) {
            $selectedKpCaseId = (int) ($mahasiswaSeminarHasil->items()[0]['kp_case_id'] ?? 0);
        }

        return Inertia::render('Penilaian/PenilaianDosen/Index', [
            'mahasiswaSeminarHasil' => $mahasiswaSeminarHasil,
            'filters' => [
                'search' => $request->string('search')->value(),
                'periode_id' => $periodeId,
            ],
            'allPeriodes' => $this->service->getAllPeriodesForDosen(),
            'selectedPeriodeId' => $periodeId,
            'selectedKpCaseId' => $selectedKpCaseId ?: null,
        ]);
    }
}
