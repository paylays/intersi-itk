<?php

namespace App\Http\Controllers\Penilaian;

use App\Http\Controllers\Controller;
use App\Http\Requests\Penilaian\StoreKonversiMagangKpRequest;
use App\Services\Penilaian\KonversiMagangKpService;
use Exception;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class KonversiMagangKpController extends Controller
{
    public function __construct(
        protected KonversiMagangKpService $service
    ) {}

    public function index(Request $request): Response
    {
        $filters = $request->only(['search', 'periode_id']);

        $konversiList = $this->service->getList($filters, 10);
        $periodes = $this->service->getPeriodes();

        return Inertia::render('Penilaian/KonversiMagang/Index', [
            'konversiList' => $konversiList,
            'periodes' => $periodes,
            'filters' => $filters,
        ]);
    }

    public function store(StoreKonversiMagangKpRequest $request)
    {
        try {
            $this->service->convert(
                $request->validated(),
                (int) $request->user()->id
            );

            return back()->with('success', 'Konversi magang berhasil disimpan. Status KP mahasiswa telah diperbarui.');
        } catch (Exception $e) {
            return back()->with('error', 'Gagal melakukan konversi magang: ' . $e->getMessage());
        }
    }
}
