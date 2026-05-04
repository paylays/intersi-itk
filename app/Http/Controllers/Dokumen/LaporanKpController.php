<?php

namespace App\Http\Controllers\Dokumen;

use App\Http\Controllers\Controller;
use App\Http\Requests\LaporanKp\StoreLaporanKpRequest;
use App\Http\Requests\LaporanKp\VerifyLaporanKpRequest;
use App\Http\Resources\LaporanKpFormResource;
use App\Models\LaporanKp;
use App\Services\Dokumen\LaporanKpService;
use App\Services\Dokumen\LaporanVerificationService;
use App\Services\Dokumen\LaporanHistoryService;
use Exception;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class LaporanKpController extends Controller
{
    public function __construct(
        protected LaporanKpService $laporanService,
        protected LaporanVerificationService $verificationService,
        protected LaporanHistoryService $historyService
    ) {}

    public function index()
    {
        $user = Auth::user();

        $formData = $this->laporanService->getFormData($user);
        $laporanHistory = $this->historyService->getHistory($user);

        $responseData = LaporanKpFormResource::make($formData)->resolve();
        $responseData['laporanHistory'] = $laporanHistory;

        return Inertia::render('Laporan/Index', $responseData);
    }

    public function store(StoreLaporanKpRequest $request)
    {
        try {
            $this->laporanService->uploadLaporan($request->validated(), Auth::user());
            return back()->with('success', 'Laporan KP berhasil diajukan.');
        } catch (Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function verify(VerifyLaporanKpRequest $request, LaporanKp $laporan)
    {
        $this->authorize('verify', $laporan);

        try {
            $this->verificationService->verifyLaporan(
                $laporan,
                $request->validated()['status'],
                Auth::user()
            );
            return back()->with('success', 'Status verifikasi berhasil diperbarui.');
        } catch (Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

}
