<?php

namespace App\Imports\SumberDaya;

use App\Services\SumberDaya\KatalogKpService;
use Exception;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class KatalogKpLegacyImport implements ToCollection, WithHeadingRow
{
    private int $processed = 0;
    private int $imported = 0;
    private int $failed = 0;

    private array $errors = [];

    public function __construct(
        protected KatalogKpService $service
    ) {}

    public function collection(Collection $rows): void
    {
        foreach ($rows as $index => $row) {
            $rowNumber = $index + 2;
            $payload = $this->normalizeRow($row->toArray());

            if ($this->isRowEmpty($payload)) {
                continue;
            }

            $this->processed++;

            try {
                $this->service->importLegacyRow($payload);
                $this->imported++;
            } catch (Exception $e) {
                $this->failed++;
                $this->errors[] = 'Baris ' . $rowNumber . ': ' . $e->getMessage();
            }
        }
    }

    public function summary(): array
    {
        return [
            'processed' => $this->processed,
            'imported' => $this->imported,
            'failed' => $this->failed,
            'errors' => $this->errors,
        ];
    }

    private function normalizeRow(array $row): array
    {
        $normalized = [];

        foreach ($row as $key => $value) {
            $normalized[(string) $key] = is_string($value) ? trim($value) : $value;
        }

        return $normalized;
    }

    private function isRowEmpty(array $row): bool
    {
        foreach ($row as $value) {
            if (!is_null($value) && trim((string) $value) !== '') {
                return false;
            }
        }

        return true;
    }
}
