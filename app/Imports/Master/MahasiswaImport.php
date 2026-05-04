<?php

namespace App\Imports\Master;

use App\Services\Master\MahasiswaService;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\Importable;
use Illuminate\Support\Facades\Log;

class MahasiswaImport implements ToCollection, WithHeadingRow
{
    use Importable;

    protected MahasiswaService $service;

    public function __construct(MahasiswaService $service)
    {
        $this->service = $service;
    }

    /**
     * @param Collection $rows
     */
    public function collection(Collection $rows)
    {
        foreach ($rows as $row) {
            // Map row data
            $data = [
                'nama'          => $row['nama'] ?? $row['name'] ?? null,
                'nim'           => isset($row['nim']) ? (string) $row['nim'] : (isset($row['npm']) ? (string)$row['npm'] : null),
                'email'         => $row['email'] ?? null,
                'nomor_telepon' => isset($row['nomor_telepon']) ? (string) $row['nomor_telepon'] : (isset($row['no_telp']) ? (string)$row['no_telp'] : (isset($row['phone']) ? (string)$row['phone'] : null)),
            ];

            // Validate mandatory fields
            if (empty($data['nama']) || empty($data['nim']) || empty($data['email'])) {
                continue;
            }

            try {
                // Check for existing NIM or Email if needed, but the service often handles DB transactions.
                // However, to prevent mass failures on the first duplicate, we might want to skip or update.
                // Assuming service->create handles unique constraints by throwing exceptions which we catch here.
                $this->service->create($data);
            } catch (\Exception $e) {
                Log::error("Excel Import Error (NIM: {$data['nim']}): " . $e->getMessage());
                // Continue to next row
            }
        }
    }
}
