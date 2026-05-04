<?php

namespace App\Http\Controllers\SumberDaya;

use App\Enums\StatusKatalogKp;
use App\Enums\UserRole;
use App\Exports\KatalogKpLegacyTemplateExport;
use App\Http\Controllers\Controller;
use App\Http\Requests\SumberDaya\ImportKatalogKpRequest;
use App\Http\Requests\SumberDaya\KatalogKpRequest;
use App\Http\Resources\SumberDaya\KatalogKpResource;
use App\Imports\SumberDaya\KatalogKpLegacyImport;
use App\Models\KatalogKp;
use App\Services\SumberDaya\KatalogKpService;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;
use Maatwebsite\Excel\Facades\Excel;

class KatalogKpController extends Controller
{
    public function __construct(
        protected KatalogKpService $service
    ) {}

    public function index(Request $request): Response
    {
        $user = $request->user();
        $isManager = $user?->hasAnyRole([
            UserRole::KOORPRO->value,
            UserRole::TENDIK->value,
        ]);

        $filters = $request->only(['search', 'status']);
        if (!$isManager) {
            $filters['status'] = StatusKatalogKp::PUBLISHED->value;
        }

        $query = KatalogKp::query()
            ->with([
                'kpCase.mahasiswa',
                'kpCase.pendaftaranKp',
                'kpCase.finalPengajuanMitra',
                'kpCase.pendaftaranSeminarHasilKp',
            ])
            ->filter($filters)
            ->latest('synced_at')
            ->latest();

        if (!$isManager) {
            $query->where('status', StatusKatalogKp::PUBLISHED->value);
        }

        $katalogKps = $query
            ->paginate(10)
            ->withQueryString();

        $statusOptions = $isManager
            ? array_map(
                fn (StatusKatalogKp $status) => [
                    'value' => $status->value,
                    'label' => $status->label(),
                ],
                StatusKatalogKp::cases()
            )
            : [[
                'value' => StatusKatalogKp::PUBLISHED->value,
                'label' => StatusKatalogKp::PUBLISHED->label(),
            ]];

        return Inertia::render('SumberDaya/KatalogKp/Index', [
            'katalogKps' => KatalogKpResource::collection($katalogKps),
            'filters' => $filters,
            'statusOptions' => $statusOptions,
        ]);
    }

    public function update(KatalogKpRequest $request, KatalogKp $katalogKp)
    {
        try {
            $this->service->update($katalogKp, $request->validated());

            return to_route('sumber-daya.katalog-kp.index')
                ->with('success', 'Katalog KP berhasil diperbarui.');
        } catch (Exception $e) {
            return back()->with('error', 'Gagal memperbarui katalog: ' . $e->getMessage());
        }
    }

    public function destroy(KatalogKp $katalogKp)
    {
        try {
            $this->service->delete($katalogKp);

            return back()->with('success', 'Data katalog KP berhasil dihapus.');
        } catch (Exception $e) {
            return back()->with('error', 'Gagal menghapus katalog: ' . $e->getMessage());
        }
    }

    public function sync()
    {
        try {
            $count = $this->service->syncAllLulusKp();

            return back()->with('success', 'Sinkronisasi katalog berhasil. Data tersinkron: ' . $count . '.');
        } catch (Exception $e) {
            return back()->with('error', 'Gagal sinkronisasi katalog: ' . $e->getMessage());
        }
    }

    public function downloadTemplate()
    {
        $filename = 'Template-Import-Katalog-KP-Legacy.xlsx';

        return Excel::download(new KatalogKpLegacyTemplateExport(), $filename);
    }

    public function import(ImportKatalogKpRequest $request): RedirectResponse
    {
        try {
            $importer = new KatalogKpLegacyImport($this->service);
            Excel::import($importer, $request->file('file'));

            $summary = $importer->summary();
            if (($summary['processed'] ?? 0) === 0) {
                return back()->with('error', 'Tidak ada baris data yang dapat diproses dari file import.');
            }

            $message = 'Import selesai. Diproses: ' . $summary['processed']
                . ', berhasil: ' . $summary['imported']
                . ', gagal: ' . $summary['failed'] . '.';

            if (($summary['failed'] ?? 0) > 0 && is_array($summary['errors'])) {
                $previewErrors = array_slice($summary['errors'], 0, 3);
                if (!empty($previewErrors)) {
                    $message .= ' Detail: ' . implode(' | ', $previewErrors);
                }
            }

            if (($summary['imported'] ?? 0) === 0) {
                return back()->with('error', $message);
            }

            return back()->with('success', $message);
        } catch (Exception $e) {
            return back()->with('error', 'Gagal import katalog KP: ' . $e->getMessage());
        }
    }
}
