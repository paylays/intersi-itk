<?php

namespace App\Http\Controllers\Periode;

use App\Http\Controllers\Controller;
use App\Http\Requests\Periode\PeriodeRequest;
use App\Models\Periode;
use App\Services\Periode\PeriodeService;
use Exception;
use Inertia\Inertia;

class PeriodeController extends Controller
{
    public function __construct(
        protected PeriodeService $service
    ) {
        $this->authorizeResource(Periode::class, 'periode');
    }

    public function index()
    {
        $periodes = Periode::with(['jadwalKps' => function ($query) {
            $query->orderByRaw("
                CASE 
                    WHEN jenis_jadwal = 'Pendaftaran KP' THEN 1
                    WHEN jenis_jadwal = 'Pendaftaran Seminar Hasil KP' THEN 2
                    WHEN jenis_jadwal = 'Pelaksanaan Seminar Hasil KP' THEN 3
                    ELSE 4
                END
            ");
        }])
            ->get();

        return Inertia::render('Periode/Index', [
            'periodes' => $periodes,
        ]);
    }

    public function store(PeriodeRequest $periodeRequest)
    {
        try {
            $this->service->createNewPeriode($periodeRequest->validated());

            return back()->with('success', 'Periode KP berhasil dibuat.');

        } catch (Exception $e) {
            return back()->with('error', 'Gagal menambah periode: '.$e->getMessage());
        }
    }

    public function update(PeriodeRequest $periodeRequest, Periode $periode)
    {
        try {
            $this->service->updateExistingPeriode($periode, $periodeRequest->validated());

            return back()->with('success', 'Periode KP berhasil diperbarui.');

        } catch (Exception $e) {
            return back()->with('error', 'Gagal memperbarui periode: '.$e->getMessage());
        }
    }

    public function destroy(Periode $periode)
    {
        try {
            $this->service->deleteExistingPeriode($periode);

            return back()->with('success', 'Periode KP berhasil dihapus.');

        } catch (Exception $e) {
            return back()->with('error', 'Gagal menghapus periode: '.$e->getMessage());
        }
    }
}
