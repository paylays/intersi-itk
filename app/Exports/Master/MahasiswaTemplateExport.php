<?php

namespace App\Exports\Master;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class MahasiswaTemplateExport implements FromCollection, ShouldAutoSize, WithColumnWidths, WithHeadings, WithStyles
{
    /**
     * @return Collection
     */
    public function collection()
    {
        return collect([
            [
                'nama' => 'Contoh: Ahmad Fauzi',
                'nim' => '09021282126000',
                'email' => 'ahmad@student.unsri.ac.id',
                'nomor_telepon' => '081234567890',
            ],
            [
                'nama' => 'Contoh: Siti Aisyah',
                'nim' => '09021182126001',
                'email' => 'siti@student.unsri.ac.id',
                'nomor_telepon' => '089876543210',
            ],
        ]);
    }

    public function headings(): array
    {
        return [
            'nama',
            'nim',
            'email',
            'nomor_telepon',
        ];
    }

    public function columnWidths(): array
    {
        return [
            'A' => 35,
            'B' => 25,
            'C' => 35,
            'D' => 25,
        ];
    }

    public function styles(Worksheet $sheet)
    {
        $sheet->getStyle('A1:D1')->applyFromArray([
            'font' => [
                'bold' => true,
                'color' => ['rgb' => 'FFFFFF'],
                'size' => 12,
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => '2172C0'],
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER,
            ],
        ]);

        // Set higher row height for header
        $sheet->getRowDimension(1)->setRowHeight(35);

        // Apply borders and alignment for data
        $lastRow = $sheet->getHighestRow();
        $sheet->getStyle("A1:D{$lastRow}")->applyFromArray([
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => ['rgb' => 'D1D5DB'], // Gray-300
                ],
            ],
            'alignment' => [
                'vertical' => Alignment::VERTICAL_CENTER,
            ],
        ]);

        // Nice light blue highlight for data rows to match the header
        if ($lastRow > 1) {
            $sheet->getStyle("A2:D{$lastRow}")->applyFromArray([
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => ['rgb' => 'F0F7FF'], // Very light blue
                ],
            ]);
        }

        return [];
    }
}
