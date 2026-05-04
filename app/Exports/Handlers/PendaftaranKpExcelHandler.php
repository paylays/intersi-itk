<?php

namespace App\Exports\Handlers;

use App\Contracts\Exportable;
use App\Services\Pendaftaran\VerifyPendaftaranKpService;
use App\Exports\PendaftaranKpExport;
use Maatwebsite\Excel\Facades\Excel;

class PendaftaranKpExcelHandler implements Exportable
{
    public function __construct(
        protected VerifyPendaftaranKpService $service
    ) {}

    public function download(array $filters)
    {
        $data = $this->service->getFilteredData($filters);
        
        $filename = 'Data-Pendaftaran-KP-' . now()->format('YmdHis') . '.xlsx';

        return Excel::download(new PendaftaranKpExport($data), $filename);
    }
}
