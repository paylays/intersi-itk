<?php

namespace App\Http\Controllers\Pengajuan;

use App\Http\Controllers\Controller;
use App\Http\Requests\Pengajuan\VerifySuratPermohonanKpRequest;
use App\Models\SuratPermohonanKp;
use App\Services\Notification\KpActivityService;
use App\Services\Pengajuan\VerifySuratPermohonanKpService;
use App\Traits\ServesStorageFiles;
use Exception;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class VerifySuratPermohonanKpController extends Controller
{
    use ServesStorageFiles;

    public function __construct(
        protected VerifySuratPermohonanKpService $service,
        protected KpActivityService $activityService
    ) {
        $this->authorizeResource(SuratPermohonanKp::class, 'suratPermohonanKp');
    }

    public function index(Request $request): Response
    {
        $filters = $request->only(['search', 'status', 'semester', 'tahun_akademik']);
        $selectedKpCaseId = $request->query('kp_case_id');

        $suratPermohonanList = $this->service->getList($filters, 10);
        $summaryStats = $this->service->getSummaryStats();
        $periodes = $this->service->getAllPeriodes();

        $kpActivity = [];
        if ($selectedKpCaseId) {
            $kpActivity = $this->activityService->getKpActivities((int) $selectedKpCaseId);
        }

        return Inertia::render('Pendaftaran/SuratPermohonanKp/VerifySuratPermohonanKp/Index', [
            'suratPermohonanList' => $suratPermohonanList,
            'filters' => $filters,
            'summaryStats' => $summaryStats,
            'periodes' => $periodes,
            'kpActivity' => $kpActivity,
            'selectedKpCaseId' => $selectedKpCaseId ? (int) $selectedKpCaseId : null,
        ]);
    }

    public function verify(VerifySuratPermohonanKpRequest $request, SuratPermohonanKp $suratPermohonanKp)
    {
        $this->authorize('verify', $suratPermohonanKp);

        try {
            $this->service->verify(
                $suratPermohonanKp,
                $request->status,
                $request->catatan_penolakan
            );

            return back()->with('success', 'Surat Permohonan KP berhasil diverifikasi.');
        } catch (Exception $e) {
            return back()->with('error', 'Gagal memverifikasi Surat Permohonan KP: '.$e->getMessage());
        }
    }

    public function viewFile(SuratPermohonanKp $suratPermohonanKp, string $type)
    {
        return $this->serveFile($suratPermohonanKp->getFilePathMap(), $type);
    }
}
