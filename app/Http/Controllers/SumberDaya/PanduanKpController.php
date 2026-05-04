<?php

namespace App\Http\Controllers\SumberDaya;

use App\Enums\StatusPanduanKp;
use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Http\Requests\SumberDaya\PanduanKpRequest;
use App\Http\Resources\SumberDaya\PanduanKpResource;
use App\Models\PanduanKp;
use App\Services\SumberDaya\PanduanKpService;
use Exception;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class PanduanKpController extends Controller
{
    public function __construct(
        protected PanduanKpService $service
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
            $filters['status'] = StatusPanduanKp::PUBLISHED->value;
        }

        $query = PanduanKp::query()
            ->with('creator')
            ->filter($filters)
            ->latest();

        if (!$isManager) {
            $query->where('status', StatusPanduanKp::PUBLISHED->value);
        }

        $panduanKps = $query
            ->paginate(10)
            ->withQueryString();

        $statusOptions = $isManager
            ? array_map(
                fn (StatusPanduanKp $status) => [
                    'value' => $status->value,
                    'label' => $status->label(),
                ],
                StatusPanduanKp::cases()
            )
            : [[
                'value' => StatusPanduanKp::PUBLISHED->value,
                'label' => StatusPanduanKp::PUBLISHED->label(),
            ]];

        return Inertia::render('SumberDaya/PanduanKp/Index', [
            'panduanKps' => PanduanKpResource::collection($panduanKps),
            'filters' => $filters,
            'statusOptions' => $statusOptions,
        ]);
    }

    public function store(PanduanKpRequest $request)
    {
        try {
            $this->service->create($request->validated());

            return to_route('sumber-daya.panduan-kp.index')
                ->with('success', 'Panduan KP berhasil ditambahkan.');
        } catch (Exception $e) {
            return back()->with('error', 'Gagal menambah panduan: ' . $e->getMessage());
        }
    }

    public function update(PanduanKpRequest $request, PanduanKp $panduanKp)
    {
        try {
            $this->service->update($panduanKp, $request->validated());

            return to_route('sumber-daya.panduan-kp.index')
                ->with('success', 'Panduan KP berhasil diperbarui.');
        } catch (Exception $e) {
            return back()->with('error', 'Gagal memperbarui panduan: ' . $e->getMessage());
        }
    }

    public function destroy(PanduanKp $panduanKp)
    {
        try {
            $this->service->delete($panduanKp);

            return back()->with('success', 'Panduan KP berhasil dihapus.');
        } catch (Exception $e) {
            return back()->with('error', 'Gagal menghapus panduan: ' . $e->getMessage());
        }
    }
}
