<?php

namespace App\Exports;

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

class KatalogKpLegacyTemplateExport implements FromCollection, ShouldAutoSize, WithColumnWidths, WithHeadings, WithStyles
{
    /**
     * @return Collection
     */
    public function collection()
    {
        return collect([
            [
                'nim' => '10221001',
                'tahun_akademik' => '2024/2025',
                'semester' => 'genap',
                'mitra_kp' => 'PT Gojek Indonesia',
                'alamat_mitra' => 'Jl. Soekarno Hatta Km.15, Karang Joang',
                'jenis_bidang' => 'Software Engineering',
                'judul_kp' => 'Implementasi Microservices pada Sistem Manajemen KP',
                'sks_lulus' => 110,
                'nilai_akhir_kp' => 88.5,
                'tanggal_lulus' => '2024-08-20',
                'status_katalog' => 'published',
                'catatan' => 'Data legacy import via template',
            ],
        ]);
    }

    public function headings(): array
    {
        return [
            'nim',
            'tahun_akademik',
            'semester',
            'mitra_kp',
            'alamat_mitra',
            'jenis_bidang',
            'judul_kp',
            'sks_lulus',
            'nilai_akhir_kp',
            'tanggal_lulus',
            'status_katalog',
            'catatan',
        ];
    }

    public function columnWidths(): array
    {
        return [
            'A' => 20, // nim
            'B' => 20, // tahun_akademik
            'C' => 15, // semester
            'D' => 25, // mitra_kp
            'E' => 35, // alamat_mitra
            'F' => 25, // jenis_bidang
            'G' => 45, // judul_kp
            'H' => 12, // sks_lulus
            'I' => 15, // nilai_akhir_kp
            'J' => 15, // tanggal_lulus
            'K' => 15, // status_katalog
            'L' => 25, // catatan
        ];
    }

    public function styles(Worksheet $sheet)
    {
        $lastCol = 'L';

        // Style Header Row
        $sheet->getStyle("A1:{$lastCol}1")->applyFromArray([
            'font' => [
                'bold' => true,
                'color' => ['rgb' => 'FFFFFF'],
                'size' => 11,
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => '2172C0'], // Blue requested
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
        $sheet->getStyle("A1:{$lastCol}{$lastRow}")->applyFromArray([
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

        // Nice light blue highlight for data rows
        if ($lastRow > 1) {
            $sheet->getStyle("A2:{$lastCol}{$lastRow}")->applyFromArray([
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => ['rgb' => 'F0F7FF'], // Very light blue
                ],
            ]);
        }

        return [];
    }
}
