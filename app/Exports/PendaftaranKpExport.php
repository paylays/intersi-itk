<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class PendaftaranKpExport implements FromCollection, WithHeadings, WithStyles, WithColumnWidths
{
    protected $data;

    public function __construct($data)
    {
        $this->data = $data;
    }

    public function collection()
    {
        return $this->data->map(function ($item, $index) {
            return [
                'no' => $index + 1,
                'nim' => $item->mahasiswa->nim ?? '-',
                'nama' => $item->mahasiswa->user->name ?? '-',
                'prodi' => $item->mahasiswa->prodi ?? 'Sistem Informasi',
                'mitra' => $item->pengajuanMitraKp?->nama_mitra ?? '-',
                'alamat' => $item->pengajuanMitraKp?->alamat_mitra ?? '-',
                'bidang' => $item->jenis_bidang,
                'sks' => $item->sks_lulus,
                'status' => $item->status,
                'periode' => $item->periode->tahun_akademik ?? '-',
            ];
        });
    }

    public function headings(): array
    {
        return [
            'No',
            'NIM',
            'Nama Mahasiswa',
            'Program Studi',
            'Nama Mitra',
            'Alamat Mitra',
            'Bidang KP',
            'SKS Lulus',
            'Status',
            'Periode',
        ];
    }

    public function styles(Worksheet $sheet)
    {
        $sheet->getStyle('A1:J1')->applyFromArray([
            'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '4472C4']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
            'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN]],
        ]);

        // Style data rows
        $sheet->getStyle('A2:J' . ($this->data->count() + 1))->applyFromArray([
            'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN]],
            'alignment' => ['vertical' => Alignment::VERTICAL_CENTER],
        ]);

        // Center alignment untuk kolom No, SKS, Status
        $sheet->getStyle('A2:A' . ($this->data->count() + 1))->applyFromArray(['alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER]]);
        $sheet->getStyle('H2:H' . ($this->data->count() + 1))->applyFromArray(['alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER]]);
        $sheet->getStyle('I2:I' . ($this->data->count() + 1))->applyFromArray(['alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER]]);

        return [];
    }

    public function columnWidths(): array
    {
        return [
            'A' => 5,
            'B' => 12,
            'C' => 20,
            'D' => 15,
            'E' => 20,
            'F' => 25,
            'G' => 15,
            'H' => 10,
            'I' => 12,
            'J' => 15,
        ];
    }
}
