<?php

namespace App\Models;

use App\Enums\Semester;
use App\Enums\StatusPeriode;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property string $tahun_akademik
 * @property Semester $semester
 * @property StatusPeriode $status_periode
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property-read string $nama_periode
 * @property-read Collection<int, Jadwal> $jadwalKps
 * @property-read Collection<int, KpCase> $kpCases
 */
class Periode extends Model
{
    protected $table = 'periode_kps';

    protected $fillable = [
        'tahun_akademik',
        'semester',
        'status_periode',
    ];

    protected $casts = [
        'semester' => Semester::class,
        'status_periode' => StatusPeriode::class,
    ];

    public function jadwalKps(): HasMany
    {
        return $this->hasMany(Jadwal::class, 'periode_id');
    }

    public function kpCases(): HasMany // NEW
    {
        return $this->hasMany(KpCase::class, 'periode_id');
    }

    public function getNamaPeriodeAttribute(): string
    {
        $semesterLabel = $this->semester instanceof Semester
            ? $this->semester->label()
            : (string) $this->semester;

        return "{$this->tahun_akademik} ({$semesterLabel})";
    }

    public static function aktif(): ?self
    {
        return static::where('status_periode', StatusPeriode::AKTIF)->first();
    }

    public function activate(): void
    {
        self::where('id', '!=', $this->id)
            ->where('status_periode', StatusPeriode::AKTIF)
            ->update(['status_periode' => StatusPeriode::NONAKTIF]);

        $this->update(['status_periode' => StatusPeriode::AKTIF]);

        $this->jadwalKps()->update(['status_jadwal' => StatusPeriode::AKTIF]);
    }

    public function getTotalMahasiswaKp(): int
    {
        return $this->kpCases()->count();
    }

    public function getTotalLulusKp(): int
    {
        return $this->kpCases()->where('status_kp', 'LULUS_KP')->count();
    }
}
