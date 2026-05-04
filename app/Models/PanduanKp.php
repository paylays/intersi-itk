<?php

namespace App\Models;

use App\Enums\StatusPanduanKp;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PanduanKp extends Model
{
    use HasFactory;

    protected $fillable = [
        'judul',
        'file_path',
        'status',
        'created_by',
        'published_at',
    ];

    protected $casts = [
        'status' => StatusPanduanKp::class,
        'published_at' => 'datetime',
    ];

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function scopeFilter(Builder $query, array $filters): void
    {
        $query->when($filters['search'] ?? null, function ($query, $search) {
            $query->where('judul', 'like', '%' . $search . '%');
        });

        $query->when($filters['status'] ?? null, function ($query, $status) {
            if ($status !== '' && $status !== null) {
                $query->where('status', $status);
            }
        });
    }
}
