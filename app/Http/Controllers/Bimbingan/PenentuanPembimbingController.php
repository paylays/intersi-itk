<?php

namespace App\Http\Controllers\Bimbingan;

use App\Enums\StatusPeriode;
use App\Http\Controllers\Controller;
use App\Http\Requests\AssignPembimbingRequest;
use App\Models\Periode;
use App\Services\Bimbingan\PenentuanPembimbingService;
use Exception;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class PenentuanPembimbingController extends Controller
{
    public function __construct(
        protected PenentuanPembimbingService $service
    ) {}

    public function index(Request $request)
    {
        $periodeId = $request->input('periode_id');
        $data = $this->service->getData($periodeId);

        if (empty($data['periode'])) {
            return back()
                ->with('error', 'Tidak ada periode yang tersedia.');
        }

        $selectedPeriode = $data['periode'];
        
        $allPeriodes = Periode::orderByDesc('tahun_akademik')
            ->orderByDesc('semester')
            ->get()
            ->map(fn($p) => [
                'id' => $p->id,
                'label' => $p->nama_periode,
                'is_active' => $p->status_periode === StatusPeriode::AKTIF
            ]);

        return Inertia::render('Bimbingan/PenentuanPembimbing/Index', [
            'dosens' => $data['dosens'],
            'unassignedStudents' => $data['unassigned'],
            'selectedPeriode' => $selectedPeriode,
            'allPeriodes' => $allPeriodes,
            'isActivePeriode' => $selectedPeriode->status_periode === StatusPeriode::AKTIF
        ]);
    }

    public function update(AssignPembimbingRequest $request)
    {
        try {
            $this->service->assignPembimbing(
                $request->validated('pendaftaran_id'),
                $request->validated('dosen_id')
            );

            return back()
                ->with('success', 'Pembimbing berhasil diperbarui.');

        } catch (Exception $e) {
            return back()
                ->with('error', 'Gagal assign pembimbing: ' . $e->getMessage());
        }
    }

    public function draftAssign(Request $request)
    {
        $data = $request->validate([
            'pendaftaran_ids' => ['required', 'array', 'min:1'],
            'pendaftaran_ids.*' => ['integer', 'exists:pendaftaran_kps,id'],
            'dosen_id' => ['required', 'integer', 'exists:dosens,id'],
        ]);

        try {
            $count = $this->service->draftAssignPembimbing(
                $data['pendaftaran_ids'],
                (int) $data['dosen_id']
            );

            return back()
                ->with('success', "Draft assignment berhasil disimpan untuk {$count} mahasiswa.");

        } catch (Exception $e) {
            return back()
                ->with('error', 'Gagal simpan draft: ' . $e->getMessage());
        }
    }

    public function publish(Request $request)
    {
        $data = $request->validate([
            'pendaftaran_ids' => ['required', 'array', 'min:1'],
            'pendaftaran_ids.*' => ['integer', 'exists:pendaftaran_kps,id'],
        ]);

        try {
            $count = $this->service->publishAssignments($data['pendaftaran_ids']);

            return back()
                ->with('success', "Assignment berhasil dipublish untuk {$count} mahasiswa. Notifikasi telah dikirim.");

        } catch (Exception $e) {
            return back()
                ->with('error', 'Gagal publish assignment: ' . $e->getMessage());
        }
    }
}
