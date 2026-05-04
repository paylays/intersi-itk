<?php

namespace App\Http\Controllers\Dokumen;

use App\Http\Controllers\Controller;
use App\Models\Periode;
use App\Models\User;
use App\Services\Dokumen\LaporanVerificationService;
use App\Services\Dokumen\ProposalVerificationService;
use App\Services\Dokumen\VerifyDokumenService;
use App\Services\Notification\KpActivityService;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class VerifyDokumenController extends Controller
{
    public function __construct(
        protected VerifyDokumenService $verifyDokumenService,
        protected ProposalVerificationService $proposalVerificationService,
        protected LaporanVerificationService $laporanVerificationService,
        protected KpActivityService $activityService
    ) {}

    public function index(Request $request)
    {
        /** @var User $user */
        $user = Auth::user();

        $isKoorpro = $user->isKoorpro();
        $isDosen = $user->isDosen();

        if (! $isKoorpro && ! $isDosen) {
            abort(403, 'Anda tidak memiliki akses ke halaman ini.');
        }

        $selectedKpCaseId = $request->query('kp_case_id');
        $filters = $request->all();

        try {
            $verifications = $this->verifyDokumenService->getDashboardData($user, $filters);
            $kpActivity = [];
            $periodes = Periode::orderBy('tahun_akademik', 'desc')->get();

            if ($selectedKpCaseId) {
                $kpActivity = $this->activityService->getKpActivities((int) $selectedKpCaseId);
            }

            $view = $isKoorpro ? 'Dokumen/VerifyByKoorpro/Index' : 'Dokumen/VerifyByDosen/Index';

            return Inertia::render($view, [
                'verifications' => $verifications,
                'kpActivity' => $kpActivity,
                'selectedKpCaseId' => $selectedKpCaseId ? (int) $selectedKpCaseId : null,
                'filters' => $filters,
                'periodes' => $periodes,
            ]);
        } catch (Exception $e) {
            if ($isDosen && ! $isKoorpro) {
                return redirect()->back()->with('error', $e->getMessage());
            }
            abort(403, $e->getMessage());
        }
    }
}
