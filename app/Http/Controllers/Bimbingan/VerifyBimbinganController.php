<?php

namespace App\Http\Controllers\Bimbingan;

use App\Http\Controllers\Controller;
use App\Models\Bimbingan;
use App\Models\KpCase;
use App\Services\Bimbingan\VerifyBimbinganService;
use App\Services\Notification\KpActivityService;
use Exception;
use Illuminate\Http\Request;
use Inertia\Inertia;

class VerifyBimbinganController extends Controller
{
    public function __construct(
        protected VerifyBimbinganService $service,
        protected KpActivityService $activityService
    ) {}

    public function index(Request $request)
    {
        $dosen = $this->dosen();

        $tahunAkademik = $request->input('tahun_akademik');
        $semester = $request->input('semester');

        // Check for 'all' or default to active
        if ($request->has('tahun_akademik') && $tahunAkademik === '') {
             $tahunAkademik = null;
             $semester = null;
        } elseif (!$request->has('tahun_akademik')) {
            $activePeriode = $this->service->getActivePeriode();
            $tahunAkademik = $activePeriode?->tahun_akademik;
            $semester = $activePeriode?->semester?->value;
        }

        $selectedKpCaseId = $request->query('kp_case_id');

        $allPeriodes = $this->service->getAllPeriodes();

        $mahasiswaBimbingan = $this->service->getMahasiswaBimbingan(
            dosen: $dosen,
            tahunAkademik: $tahunAkademik,
            semester: $semester,
            search: $request->string('search')->value(),
            perPage: 10
        );

        $summaryStats = $this->service->getSummaryStats($dosen, $tahunAkademik, $semester);

        $bimbingans = [];
        if ($selectedKpCaseId) {
            try {
                $detail = $this->service->getKpCaseDetail($dosen->id, (int) $selectedKpCaseId);
                $bimbingans = $detail['bimbingans'];
            } catch (Exception $e) {
                // Return empty if error
            }
        }

        return Inertia::render('Bimbingan/VerifyBimbingan/Index', [
            'mahasiswaBimbingan' => $mahasiswaBimbingan,
            'summaryStats' => $summaryStats,
            'filters' => [
                'search' => $request->string('search')->value(),
                'tahun_akademik' => $tahunAkademik,
                'semester' => $semester,
            ],
            'allPeriodes' => $allPeriodes,
            'bimbingans' => $bimbingans,
            'selectedKpCaseId' => $selectedKpCaseId ? (int) $selectedKpCaseId : null,
        ]);
    }

    public function show(KpCase $kpCase)
    {
        $dosen = $this->dosen();

        try {
            $data = $this->service->getKpCaseDetail($dosen->id, $kpCase->id);

            return Inertia::render('Bimbingan/RiwayatBimbingan/Index', $data);
        } catch (Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function approve(Request $request, Bimbingan $bimbingan)
    {
        $dosen = $this->dosen();

        try {
            $this->service->approveBimbingan($dosen->id, $bimbingan->id);

            return back()->with('success', 'Catatan bimbingan berhasil disetujui.');
        } catch (Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}
