<?php

namespace App\Services\Bimbingan;

use App\Enums\StatusBimbingan;
use App\Http\Resources\BimbinganResource;
use App\Models\Bimbingan;
use App\Models\KpCase;
use App\Models\Periode;
use Exception;

class BimbinganService
{
    public function getDataBimbinganMahasiswa(int $mahasiswaId): array
    {
        $activePeriode = Periode::aktif();

        $queryBase = KpCase::with(['dosen.user'])
            ->where('mahasiswa_id', $mahasiswaId);

        // 1. Jika ada periode aktif, cari di periode tersebut
        $kpCase = null;
        if ($activePeriode) {
            $kpCase = (clone $queryBase)->where('periode_id', $activePeriode->id)->first();
        }

        if (! $kpCase) {
            // 2. Jika tidak ada di periode aktif, ambil yang terbaru
            $latestCase = (clone $queryBase)->latest()->first();

            // Case 1: Lulus KP -> tampilkan history
            if ($latestCase && $latestCase->isLulusKp()) {
                $kpCase = $latestCase;
            } else {
                // Case 2: Belum lulus/gagal di periode lama, dan ada periode baru aktif -> reset
                if ($activePeriode) {
                    $kpCase = null; // Tetap null agar reset
                } else {
                    $kpCase = $latestCase; // Tidak ada periode aktif, tunjukkan yang terakhir
                }
            }
        }

        $bimbingans = Bimbingan::whereHas('kpCase', fn ($q) => $q->where('mahasiswa_id', $mahasiswaId))
            ->orderBy('tanggal_bimbingan', 'desc')
            ->orderBy('created_at', 'desc')
            ->get();

        if (! $kpCase) {
            return [
                'canAddBimbingan' => false,
                'isCaseInActivePeriode' => false,
                'dosen' => null,
                'bimbingans' => BimbinganResource::collection($bimbingans)->resolve(),
                'error' => $activePeriode ? 'Anda belum terdaftar di periode aktif ini. Silakan melakukan pendaftaran terlebih dahulu.' : 'Anda belum memiliki data Kerja Praktik.',
            ];
        }

        $isCaseInActivePeriode = $activePeriode && $kpCase->periode_id === $activePeriode->id;
        $dosenAssigned = $kpCase->hasDosen() && $kpCase->isAssignmentPublished();
        $canAddBimbingan = $isCaseInActivePeriode && $dosenAssigned;

        $dosenData = null;
        if ($dosenAssigned) {
            $dosenData = [
                'nama_dosen' => $kpCase->dosen->user->name ?? $kpCase->dosen->nama_dosen,
                'photo' => $kpCase->dosen->user->photo ?? null,
            ];
        }

        return [
            'canAddBimbingan' => $canAddBimbingan,
            'isCaseInActivePeriode' => $isCaseInActivePeriode,
            'dosen' => $dosenData,
            'bimbingans' => BimbinganResource::collection($bimbingans)->resolve(),
            'error' => ! $isCaseInActivePeriode ? 'Data bimbingan ini berasal dari periode sebelumnya. Penambahan bimbingan hanya diperbolehkan pada periode aktif.' : null,
        ];
    }

    public function storeBimbingan(array $payload, int $mahasiswaId): Bimbingan
    {
        $activePeriode = Periode::aktif();
        if (! $activePeriode) {
            throw new Exception('Tidak ada periode akademik yang aktif.');
        }

        $kpCase = KpCase::where('mahasiswa_id', $mahasiswaId)
            ->where('periode_id', $activePeriode->id)
            ->first();

        if (! $kpCase || ! $kpCase->hasDosen() || ! $kpCase->isAssignmentPublished()) {
            throw new Exception('Anda belum memiliki dosen pembimbing. Tidak dapat menambah bimbingan.');
        }

        return Bimbingan::create([
            'kp_case_id' => $kpCase->id,
            'tanggal_bimbingan' => $payload['tanggal_bimbingan'],
            'rangkuman' => $payload['rangkuman'],
            'keterangan' => $payload['keterangan'] ?? null,
            'status' => StatusBimbingan::MENUNGGU_PERSETUJUAN,
        ]);
    }

    public function updateBimbingan(Bimbingan $bimbingan, array $payload): Bimbingan
    {
        if (! $bimbingan->canBeEditedOrDeleted()) {
            throw new Exception('Catatan bimbingan sudah disetujui, tidak dapat diubah.');
        }

        $bimbingan->update([
            'tanggal_bimbingan' => $payload['tanggal_bimbingan'],
            'rangkuman' => $payload['rangkuman'],
            'keterangan' => $payload['keterangan'] ?? null,
        ]);

        return $bimbingan->fresh();
    }

    public function deleteBimbingan(Bimbingan $bimbingan): void
    {
        if (! $bimbingan->canBeEditedOrDeleted()) {
            throw new Exception('Catatan bimbingan sudah disetujui, tidak dapat dihapus.');
        }

        $bimbingan->delete();
    }
}
