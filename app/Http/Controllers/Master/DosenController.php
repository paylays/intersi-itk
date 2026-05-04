<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Http\Requests\Master\DosenRequest;
use App\Http\Resources\Master\DosenResource;
use App\Models\Dosen;
use App\Services\Master\DosenService;
use Exception;
use Illuminate\Http\Request;
use Inertia\Inertia;

class DosenController extends Controller
{
    public function __construct(
        protected DosenService $service
    ) {
        $this->authorizeResource(Dosen::class, 'dosen');
    }

    public function index(Request $request)
    {
        $dosens = Dosen::with('user.roles')
            ->orderBy('nip', 'asc')
            ->filter($request->only(['search', 'role']))
            ->paginate(10)
            ->withQueryString();

        return Inertia::render('Master/Dosen/Index', [
            'dosens' => DosenResource::collection($dosens),
            'filters' => $request->only(['search', 'role']),
        ]);
    }

    public function store(DosenRequest $dosenRequest)
    {
        try {
            $this->service->create($dosenRequest->validated());

            return back()->with('success', 'Data dosen berhasil ditambahkan.');

        } catch (Exception $e) {
            return back()->with('error', 'Gagal menambah data: '.$e->getMessage());
        }
    }

    public function update(DosenRequest $dosenRequest, Dosen $dosen)
    {
        try {
            $this->service->update($dosen, $dosenRequest->validated());

            return back()->with('success', 'Data dosen berhasil diperbarui.');

        } catch (Exception $e) {
            return back()->with('error', 'Gagal memperbarui data: '.$e->getMessage());
        }
    }

    public function destroy(Dosen $dosen)
    {
        try {
            $this->service->delete($dosen);

            return back()->with('success', 'Data dosen berhasil dihapus.');

        } catch (Exception $e) {
            return back()->with('error', 'Gagal menghapus data: '.$e->getMessage());
        }
    }
}
