<?php

namespace App\Http\Controllers\Bimbingan;

use App\Http\Controllers\Controller;
use App\Http\Requests\Bimbingan\StoreBimbinganRequest;
use App\Http\Requests\Bimbingan\UpdateBimbinganRequest;
use App\Models\Bimbingan;
use App\Services\Bimbingan\BimbinganService;
use Exception;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class BimbinganController extends Controller
{
    public function __construct(
        protected BimbinganService $service
    ) {}

    public function index(): Response|RedirectResponse
    {
        $mahasiswa = $this->mahasiswa();

        try {
            $pageProps = $this->service->getDataBimbinganMahasiswa($mahasiswa->id);

            return Inertia::render('Bimbingan/Index', $pageProps);
        } catch (Exception $e) {
            return redirect()->route('dashboard')
                ->with('error', $e->getMessage());
        }
    }

    public function store(StoreBimbinganRequest $request): RedirectResponse
    {
        try {
            $mahasiswa = $this->mahasiswa();
            $this->service->storeBimbingan($request->validated(), $mahasiswa->id);

            return back()->with('success', 'Catatan bimbingan berhasil ditambahkan.');
        } catch (Exception $e) {
            return back()->with('error', 'Gagal menambahkan bimbingan: '.$e->getMessage());
        }
    }

    public function update(UpdateBimbinganRequest $request, Bimbingan $bimbingan): RedirectResponse
    {
        try {
            $mahasiswa = $this->mahasiswa();

            if ($bimbingan->kpCase->mahasiswa_id !== $mahasiswa->id) {
                return back()->with('error', 'Anda tidak memiliki akses untuk mengubah data ini.');
            }

            $this->service->updateBimbingan($bimbingan, $request->validated());

            return back()->with('success', 'Catatan bimbingan berhasil diperbarui.');
        } catch (Exception $e) {
            return back()->with('error', 'Gagal memperbarui bimbingan: '.$e->getMessage());
        }
    }

    public function destroy(Bimbingan $bimbingan): RedirectResponse
    {
        try {
            $mahasiswa = $this->mahasiswa();

            if ($bimbingan->kpCase->mahasiswa_id !== $mahasiswa->id) {
                return back()->with('error', 'Anda tidak memiliki akses untuk menghapus data ini.');
            }

            $this->service->deleteBimbingan($bimbingan);

            return back()->with('success', 'Catatan bimbingan berhasil dihapus.');
        } catch (Exception $e) {
            return back()->with('error', 'Gagal menghapus bimbingan: '.$e->getMessage());
        }
    }
}
