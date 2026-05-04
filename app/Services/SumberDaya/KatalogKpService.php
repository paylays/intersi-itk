<?php

namespace App\Services\SumberDaya;

use App\Enums\AssignmentStatus;
use App\Enums\Semester;
use App\Enums\StatusKatalogKp;
use App\Enums\StatusKp;
use App\Enums\StatusPendaftaranKp;
use App\Enums\StatusPendaftaranSeminarHasilKp;
use App\Enums\StatusPeriode;
use App\Models\KatalogKp;
use App\Models\KpCase;
use App\Models\Mahasiswa;
use App\Models\PendaftaranKp;
use App\Models\PendaftaranSeminarHasilKp;
use App\Models\PengajuanMitraKp;
use App\Models\Periode;
use Carbon\Carbon;
use Exception;
use Illuminate\Support\Facades\DB;
use PhpOffice\PhpSpreadsheet\Shared\Date as ExcelDate;

class KatalogKpService
{
    private const PLACEHOLDER_FILE_PATH = 'legacy-import/placeholder.pdf';

    public function syncFromKpCase(KpCase $kpCase): ?KatalogKp
    {
        $kpCase->loadMissing(['mahasiswa', 'finalPengajuanMitra', 'pendaftaranSeminarHasilKp']);

        if ($kpCase->status_kp !== StatusKp::LULUS_KP) {
            KatalogKp::query()
                ->where('kp_case_id', $kpCase->id)
                ->update(['status' => StatusKatalogKp::ARCHIVED->value, 'synced_at' => now()]);

            return null;
        }

        return DB::transaction(function () use ($kpCase) {
            return KatalogKp::updateOrCreate(
                ['kp_case_id' => $kpCase->id],
                [
                    'status' => StatusKatalogKp::PUBLISHED->value,
                    'synced_at' => now(),
                ]
            );
        });
    }

    public function syncAllLulusKp(): int
    {
        $kpCases = KpCase::query()
            ->where('status_kp', StatusKp::LULUS_KP->value)
            ->get();

        foreach ($kpCases as $kpCase) {
            if ($kpCase instanceof KpCase) {
                $this->syncFromKpCase($kpCase);
            }
        }

        return $kpCases->count();
    }

    public function update(KatalogKp $katalogKp, array $data): KatalogKp
    {
        $katalogKp->update([
            'status' => $data['status'],
        ]);

        return $katalogKp->fresh();
    }

    public function delete(KatalogKp $katalogKp): bool
    {
        return $katalogKp->delete();
    }

    public function importLegacyRow(array $row): void
    {
        DB::transaction(function () use ($row) {
            $nim = $this->requiredString($row, 'nim');
            $tahunAkademik = $this->requiredString($row, 'tahun_akademik');
            $semester = strtolower($this->requiredString($row, 'semester'));
            $mitraKp = $this->requiredString($row, 'mitra_kp');
            $alamatMitra = $this->requiredString($row, 'alamat_mitra');
            $jenisBidang = $this->requiredString($row, 'jenis_bidang');
            $judulKp = $this->requiredString($row, 'judul_kp');

            if (!in_array($semester, Semester::values(), true)) {
                throw new Exception('Nilai semester harus ganjil atau genap.');
            }

            $statusKatalog = strtolower((string) ($row['status_katalog'] ?? StatusKatalogKp::PUBLISHED->value));
            if (!in_array($statusKatalog, StatusKatalogKp::values(), true)) {
                throw new Exception('Status katalog tidak valid. Gunakan published atau archived.');
            }

            $sksLulus = $this->parseSksLulus($row['sks_lulus'] ?? null);
            $nilaiAkhirKp = $this->parseNilaiAkhir($row['nilai_akhir_kp'] ?? null);
            $tanggalLulus = $this->parseTanggalLulus($row['tanggal_lulus'] ?? null);

            $mahasiswa = Mahasiswa::query()
                ->where('nim', $nim)
                ->first();

            if (!$mahasiswa instanceof Mahasiswa) {
                throw new Exception('Mahasiswa dengan NIM ' . $nim . ' tidak ditemukan.');
            }

            $periode = Periode::query()->firstOrCreate(
                [
                    'tahun_akademik' => $tahunAkademik,
                    'semester' => $semester,
                ],
                [
                    'status_periode' => StatusPeriode::NONAKTIF,
                ]
            );

            $kpCase = KpCase::query()->firstOrNew([
                'mahasiswa_id' => $mahasiswa->id,
                'periode_id' => $periode->id,
            ]);

            $kpCase->status_kp = StatusKp::LULUS_KP;
            $kpCase->is_finalized = true;
            $kpCase->finalized_at = $tanggalLulus;
            $kpCase->assignment_status = AssignmentStatus::PUBLISHED;
            $kpCase->published_at = $kpCase->published_at ?? now();
            $kpCase->nilai_akhir_kp = $nilaiAkhirKp;
            $kpCase->mitra_final = $mitraKp;
            $kpCase->save();

            $pengajuanMitra = $kpCase->finalPengajuanMitra;
            if ($pengajuanMitra instanceof PengajuanMitraKp) {
                $pengajuanMitra->update([
                    'nama_mitra' => $mitraKp,
                    'alamat_mitra' => $alamatMitra,
                    'status_penerimaan' => 'accepted',
                ]);
            } else {
                $pengajuanMitra = PengajuanMitraKp::query()->create([
                    'kp_case_id' => $kpCase->id,
                    'nama_mitra' => $mitraKp,
                    'alamat_mitra' => $alamatMitra,
                    'status_penerimaan' => 'accepted',
                ]);

                $kpCase->final_pengajuan_mitra_kp_id = $pengajuanMitra->id;
                $kpCase->mitra_final = $mitraKp;
                $kpCase->save();
            }

            PendaftaranKp::query()->updateOrCreate(
                ['kp_case_id' => $kpCase->id],
                [
                    'pengajuan_mitra_kp_id' => $pengajuanMitra->id,
                    'sks_lulus' => $sksLulus,
                    'jenis_bidang' => $jenisBidang,
                    'status' => StatusPendaftaranKp::LOLOS_VERIFIKASI,
                    'catatan_penolakan' => null,
                ]
            );

            $seminar = PendaftaranSeminarHasilKp::query()
                ->where('kp_case_id', $kpCase->id)
                ->where('is_active', true)
                ->first();

            if ($seminar instanceof PendaftaranSeminarHasilKp) {
                $seminar->update([
                    'judul_kp' => $judulKp,
                    'status' => StatusPendaftaranSeminarHasilKp::LOLOS_VERIFIKASI,
                    'catatan_penolakan' => null,
                    'file_laporan_kp_path' => $seminar->file_laporan_kp_path ?: self::PLACEHOLDER_FILE_PATH,
                    'form_kp002_path' => $seminar->form_kp002_path ?: self::PLACEHOLDER_FILE_PATH,
                    'form_kp003_path' => $seminar->form_kp003_path ?: self::PLACEHOLDER_FILE_PATH,
                    'form_kp007_path' => $seminar->form_kp007_path ?: self::PLACEHOLDER_FILE_PATH,
                    'surat_publikasi_path' => $seminar->surat_publikasi_path ?: self::PLACEHOLDER_FILE_PATH,
                    'surat_orisinalitas_path' => $seminar->surat_orisinalitas_path ?: self::PLACEHOLDER_FILE_PATH,
                    'is_active' => true,
                ]);
            } else {
                PendaftaranSeminarHasilKp::query()->create([
                    'kp_case_id' => $kpCase->id,
                    'judul_kp' => $judulKp,
                    'file_laporan_kp_path' => self::PLACEHOLDER_FILE_PATH,
                    'form_kp002_path' => self::PLACEHOLDER_FILE_PATH,
                    'form_kp003_path' => self::PLACEHOLDER_FILE_PATH,
                    'form_kp004_path' => self::PLACEHOLDER_FILE_PATH,
                    'form_kp007_path' => self::PLACEHOLDER_FILE_PATH,
                    'surat_selesai_kp_path' => self::PLACEHOLDER_FILE_PATH,
                    'sertifikat_selesai_kp_path' => self::PLACEHOLDER_FILE_PATH,
                    'surat_publikasi_path' => self::PLACEHOLDER_FILE_PATH,
                    'surat_orisinalitas_path' => self::PLACEHOLDER_FILE_PATH,
                    'status' => StatusPendaftaranSeminarHasilKp::LOLOS_VERIFIKASI,
                    'catatan_penolakan' => null,
                    'is_active' => true,
                ]);
            }

            KatalogKp::query()->updateOrCreate(
                ['kp_case_id' => $kpCase->id],
                [
                    'status' => $statusKatalog,
                    'synced_at' => now(),
                ]
            );
        });
    }

    private function requiredString(array $row, string $key): string
    {
        $value = trim((string) ($row[$key] ?? ''));

        if ($value === '') {
            throw new Exception('Kolom ' . $key . ' wajib diisi.');
        }

        return $value;
    }

    private function parseSksLulus(mixed $value): int
    {
        if (is_null($value) || trim((string) $value) === '') {
            return 0;
        }

        if (!is_numeric($value)) {
            throw new Exception('Kolom sks_lulus harus berupa angka.');
        }

        $sks = (int) $value;
        if ($sks < 0) {
            throw new Exception('Kolom sks_lulus tidak boleh negatif.');
        }

        return $sks;
    }

    private function parseNilaiAkhir(mixed $value): ?float
    {
        if (is_null($value) || trim((string) $value) === '') {
            return null;
        }

        if (!is_numeric($value)) {
            throw new Exception('Kolom nilai_akhir_kp harus berupa angka.');
        }

        return round((float) $value, 2);
    }

    private function parseTanggalLulus(mixed $value): Carbon
    {
        if (is_null($value) || trim((string) $value) === '') {
            return now();
        }

        if (is_numeric($value)) {
            return Carbon::instance(ExcelDate::excelToDateTimeObject((float) $value));
        }

        try {
            return Carbon::parse((string) $value);
        } catch (Exception) {
            throw new Exception('Kolom tanggal_lulus tidak valid. Gunakan format YYYY-MM-DD.');
        }
    }
}
