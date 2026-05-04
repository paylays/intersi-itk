<?php

namespace App\Http\Controllers\Penilaian;

use App\Http\Controllers\Controller;
use App\Http\Requests\Penilaian\UpsertNilaiDosenRequest;
use App\Models\KpCase;
use App\Services\Penilaian\PenilaianDosenService;
use App\Traits\ServesStorageFiles;
use Exception;
use Illuminate\Http\RedirectResponse;

class PenilaianDosenController extends Controller
{
    use ServesStorageFiles;

    public function __construct(
        protected PenilaianDosenService $service
    ) {}

    public function show(KpCase $kpCase): RedirectResponse
    {
        return redirect()
            ->route('penilaian-dosen.index', ['kp_case_id' => $kpCase->id]);
    }

    public function store(UpsertNilaiDosenRequest $request, KpCase $kpCase): RedirectResponse
    {
        try {
            $dosen = $this->dosen();

            $kpCase = $this->service->getKpCaseByIdForDosen($dosen->id, $kpCase->id);

            $this->service->upsertNilaiPenilaian($kpCase, $dosen->id, $request->validated());

            return back()
                ->with('success', 'Nilai penilaian berhasil disimpan.');

        } catch (Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function viewFile(KpCase $kpCase, string $type)
    {
        $dosen = $this->dosen();

        $kpCase->loadMissing('pendaftaranSeminarHasilKp');

        if ($kpCase->dosen_id !== $dosen->id) {
            abort(403);
        }

        if (!$kpCase->pendaftaranSeminarHasilKp) {
            abort(404, 'Data pendaftaran seminar hasil KP tidak ditemukan.');
        }

        return $this->serveFile($kpCase->pendaftaranSeminarHasilKp->getFilePathMap(), $type);
    }
}
