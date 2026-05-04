<?php

namespace App\Http\Controllers\Periode;

use App\Http\Controllers\Controller;
use App\Http\Requests\Periode\JadwalRequest;
use App\Models\Jadwal;
use App\Services\Periode\JadwalService;
use Exception;

class JadwalController extends Controller
{
    public function __construct(
        protected JadwalService $service
    ) {
        $this->authorizeResource(Jadwal::class, 'jadwal');
    }

    public function update(JadwalRequest $jadwalRequest, Jadwal $jadwal)
    {
        try {
            $this->service->updateJadwal($jadwal, $jadwalRequest->validated());

            return back()->with('success', 'Jadwal KP berhasil diperbarui.');

        } catch (Exception $e) {
            return back()->with('error', 'Gagal memperbarui jadwal: '.$e->getMessage());
        }
    }

    public function destroy(Jadwal $jadwal)
    {
        try {
            $this->service->deleteJadwal($jadwal);

            return back()->with('success', 'Jadwal KP berhasil dihapus.');

        } catch (Exception $e) {
            return back()->with('error', 'Gagal menghapus jadwal: '.$e->getMessage());
        }
    }
}
