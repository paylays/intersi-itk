<?php

namespace App\Http\Controllers\Penilaian;

use App\Http\Controllers\Controller;
use App\Models\KpCase;
use App\Models\PenilaianPembimbingLapangan;
use Exception;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class PenilaianPembimbingLapanganController extends Controller
{
    public function index(): Response|RedirectResponse
    {
        $mahasiswa = $this->mahasiswa();

        $kpCase = KpCase::with([
            'mahasiswa.user',
            'dosen.user',
            'periode',
            'finalPengajuanMitra',
            'penilaianPembimbingLapangan',
        ])
            ->where('mahasiswa_id', $mahasiswa->id)
            ->latest()
            ->first();

        if (! $kpCase) {
            return redirect()->route('kp.pendaftaran.index')
                ->with('error', 'Data KP tidak ditemukan. Pastikan Anda sudah mendaftar KP.');
        }

        return Inertia::render('Penilaian/PenilaianPembimbingLapangan/Index', [
            'kpCase' => $kpCase,
            'penilaianPembimbingLapangan' => $kpCase->penilaianPembimbingLapangan,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_pembimbing_lapangan' => 'required|string|max:255',
            'nip_pembimbing_lapangan' => 'nullable|string|max:50',
        ]);

        try {
            $mahasiswa = $this->mahasiswa();

            $kpCase = KpCase::where('mahasiswa_id', $mahasiswa->id)
                ->latest()
                ->firstOrFail();

            if ($kpCase->isFinalized()) {
                return back()->with('error', 'Nilai KP sudah difinalisasi dan data penilaian pembimbing lapangan tidak dapat diubah.');
            }

            PenilaianPembimbingLapangan::updateOrCreate(
                ['kp_case_id' => $kpCase->id],
                [
                    'nama_pembimbing_lapangan' => $validated['nama_pembimbing_lapangan'],
                    'nip_pembimbing_lapangan' => $validated['nip_pembimbing_lapangan'] ?? null,
                ]
            );

            return redirect()->route('kp.penilaian.pembimbing-lapangan.index')
                ->with('success', 'Data pembimbing lapangan berhasil disimpan. Silakan download Form KP-003.');

        } catch (Exception $e) {
            return back()->with('error', 'Gagal menyimpan data: '.$e->getMessage());
        }
    }
}
