<?php

namespace App\Http\Controllers\Pengajuan;

use App\Http\Controllers\Controller;
use App\Http\Requests\Pengajuan\VerifyPendaftaranKpRequest;
use App\Models\PendaftaranKp;
use App\Services\Notification\KpActivityService;
use App\Services\Pengajuan\VerifyPendaftaranKpService;
use Exception;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class VerifyPendaftaranKpController extends Controller
{
    public function __construct(
        protected VerifyPendaftaranKpService $service,
        protected KpActivityService $activityService
    ) {
        $this->authorizeResource(PendaftaranKp::class, 'pendaftaranKp');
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

        return Inertia::render('Pendaftaran/PendaftaranKp/VerifyPendaftaranKp/Index', [
            'pendaftarans' => $pendaftarans,
            'filters' => $filters,
            'periodes' => $periodes,
            'summaryStats' => $summaryStats,
            'kpActivities' => $kpActivities,
            'selectedKpCaseId' => $selectedKpCaseId ? (int) $selectedKpCaseId : null,
        ]);
    }

    public function verify(VerifyPendaftaranKpRequest $request, PendaftaranKp $pendaftaranKp)
    {
        $this->authorize('verify', $pendaftaranKp);

        try {
            $this->service->verifyPendaftaran(
                $pendaftaranKp,
                $request->status,
                $request->catatan_penolakan
            );

            return back()->with('success', 'Pendaftaran KP berhasil diverifikasi.');

        } catch (Exception $e) {
            return back()->with('error', 'Gagal memverifikasi Pendaftaran KP: '.$e->getMessage());
        }
    }

    public function updateStatusKp(Request $request, PendaftaranKp $pendaftaranKp)
    {
        $this->authorize('update', $pendaftaranKp);

        $request->validate([
            'status_kp' => 'required|in:LULUS_KP,TIDAK_LULUS_KP,BELUM_KP',
        ]);

        try {
            $this->service->updateStatusKp($pendaftaranKp, $request->status_kp);

            $message = match ($request->status_kp) {
                'LULUS_KP' => 'Mahasiswa berhasil dinyatakan Lulus KP.',
                'TIDAK_LULUS_KP' => 'Mahasiswa dinyatakan Tidak Lulus KP.',
                default => 'Status KP berhasil diperbarui.'
            };

            return back()->with('success', $message);

        } catch (Exception $e) {
            return back()->with('error', 'Gagal update status KP: '.$e->getMessage());
        }
    }

    public function destroy(PendaftaranKp $pendaftaranKp)
    {
        try {
            $this->service->deletePendaftaran($pendaftaranKp);

            return back()->with('success', 'Pendaftaran KP berhasil dihapus.');

        } catch (Exception $e) {
            return back()->with('error', 'Gagal menghapus Pendaftaran KP: '.$e->getMessage());
        }
    }
}
