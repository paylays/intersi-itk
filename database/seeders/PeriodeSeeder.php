<?php

namespace Database\Seeders;

use App\Enums\Semester;
use App\Enums\StatusPeriode;
use App\Models\Periode;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PeriodeSeeder extends Seeder
{
    /**
     * Jenis-jenis jadwal default yang dibuat otomatis untuk setiap periode
     */
    const DEFAULT_JADWAL = [
        'Pendaftaran KP',
        'Pendaftaran Seminar Hasil KP',
        'Pelaksanaan Seminar Hasil KP',
    ];

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Tahun akademik dari 2025/2026 sampai 2027/2028
        $tahunAkademikList = $this->generateTahunAkademik(2025, 2027);

        $isFirstPeriode = true;

        foreach ($tahunAkademikList as $tahunAkademik) {
            // Semester Ganjil
            $this->createPeriodeWithJadwal([
                'tahun_akademik' => $tahunAkademik,
                'semester' => Semester::GANJIL,
                'status_periode' => $isFirstPeriode ? StatusPeriode::AKTIF : StatusPeriode::NONAKTIF,
            ]);

            $isFirstPeriode = false;

            // Semester Genap
            $this->createPeriodeWithJadwal([
                'tahun_akademik' => $tahunAkademik,
                'semester' => Semester::GENAP,
                'status_periode' => StatusPeriode::NONAKTIF,
            ]);
        }
    }

    /**
     * Generate array tahun akademik
     */
    private function generateTahunAkademik(int $startYear, int $endYear): array
    {
        $tahunAkademikList = [];

        for ($year = $startYear; $year <= $endYear; $year++) {
            $nextYear = $year + 1;
            $tahunAkademikList[] = "{$year}/{$nextYear}";
        }

        return $tahunAkademikList;
    }

    /**
     * Create periode dengan jadwal default (mirip dengan PeriodeService::create)
     */
    private function createPeriodeWithJadwal(array $data): Periode
    {
        return DB::transaction(function () use ($data) {
            // 1. Create Periode
            $periode = Periode::create([
                'tahun_akademik' => $data['tahun_akademik'],
                'semester' => $data['semester'],
                'status_periode' => $data['status_periode'],
            ]);

            // 2. Create Default Jadwal untuk periode ini
            foreach (self::DEFAULT_JADWAL as $jenisJadwal) {
                $periode->jadwalKps()->create([
                    'jenis_jadwal' => $jenisJadwal,
                    'tgl_buka' => null,
                    'tgl_tutup' => null,
                    'status_jadwal' => 'nonaktif',
                ]);
            }

            // 3. Jika status AKTIF, jalankan activate (menonaktifkan periode lain)
            if ($data['status_periode'] === StatusPeriode::AKTIF) {
                $periode->activate();
            }

            return $periode;
        });
    }
}
