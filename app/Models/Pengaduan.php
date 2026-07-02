<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pengaduan extends Model
{
    protected $fillable = [
        'user_id',
        'isi_laporan',
        'foto',
        'status',
        'tanggapan',
        'tgl_tanggapan',
        'petugas_id',
    ];

    protected function casts(): array
    {
        return [
            'tgl_tanggapan' => 'datetime',
        ];
    }

    // Relasi ke pelapor (masyarakat)
    public function pelapor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Relasi ke petugas yang menangani
    public function petugas(): BelongsTo
    {
        return $this->belongsTo(User::class, 'petugas_id');
    }

    public function getStatusBadgeAttribute(): string
    {
        return match ($this->status) {
            'menunggu' => '<span class="badge bg-danger">Menunggu</span>',
            'proses'   => '<span class="badge bg-warning text-dark">Proses</span>',
            'selesai'  => '<span class="badge bg-success">Selesai</span>',
            default    => '<span class="badge bg-secondary">-</span>',
        };
    }
}
