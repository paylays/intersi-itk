<?php

namespace App\Http\Controllers\Master;

use App\Exports\Master\MahasiswaTemplateExport;
use App\Http\Controllers\Controller;
use App\Http\Requests\Master\MahasiswaRequest;
use App\Http\Resources\Master\MahasiswaResource;
use App\Imports\Master\MahasiswaImport;
use App\Models\Mahasiswa;
use App\Services\Master\MahasiswaService;
use Exception;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Maatwebsite\Excel\Facades\Excel;

class MahasiswaController extends Controller
{
    public function __construct(
        protected MahasiswaService $service
    ) {
        $this->authorizeResource(Mahasiswa::class, 'mahasiswa');
    }

    public function index(Request $request)
    {
        $mahasiswas = Mahasiswa::with('user.roles')
            ->orderBy('nim', 'asc')
            ->filter($request->only(['search']))
            ->paginate(10)
            ->withQueryString();

        return Inertia::render('Master/Mahasiswa/Index', [
            'mahasiswas' => MahasiswaResource::collection($mahasiswas),
            'filters' => $request->only(['search']),
        ]);
    }

    public function store(MahasiswaRequest $mahasiswaRequest)
    {
        try {
            $this->service->create($mahasiswaRequest->validated());

            return back()->with('success', 'Data mahasiswa berhasil ditambahkan.');

        } catch (Exception $e) {
            return back()->with('error', 'Gagal menambah data: '.$e->getMessage());
        }
    }

    public function update(MahasiswaRequest $mahasiswaRequest, Mahasiswa $mahasiswa)
    {
        try {
            $this->service->update($mahasiswa, $mahasiswaRequest->validated());

            return back()->with('success', 'Data mahasiswa berhasil diperbarui.');

        } catch (Exception $e) {
            return back()->with('error', 'Gagal memperbarui data: '.$e->getMessage());
        }
    }

    public function destroy(Mahasiswa $mahasiswa)
    {
        try {
            $this->service->delete($mahasiswa);

            return back()->with('success', 'Data mahasiswa berhasil dihapus.');

        } catch (Exception $e) {
            return back()->with('error', 'Gagal menghapus data: '.$e->getMessage());
        }
    }

    public function downloadTemplate()
    {
        $this->authorize('import', Mahasiswa::class);

        return Excel::download(new MahasiswaTemplateExport, 'template_import_mahasiswa.xlsx');
    }

    public function import(Request $request)
    {
        $this->authorize('import', Mahasiswa::class);

        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv|max:2048',
        ]);

        try {
            Excel::import(new MahasiswaImport($this->service), $request->file('file'));

            return back()->with('success', 'Data mahasiswa berhasil diimpor.');

        } catch (Exception $e) {
            return back()->with('error', 'Gagal mengimpor data: '.$e->getMessage());
        }
    }
}
