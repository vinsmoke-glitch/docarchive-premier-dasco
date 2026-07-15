<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Carbon\Carbon;

class Pipeline extends Model
{
    protected $fillable = [
        'pekerjaan', 'jenis_pekerjaan', 'industry_category', 'pemberi_kerja',
        'nilai_pekerjaan', 'real_value', 'tanggal_mulai', 'tanggal_selesai', 'status',
        'cp1_name', 'cp1_jabatan', 'cp1_hp', 'cp1_email',
        'cp2_name', 'cp2_jabatan', 'cp2_hp', 'cp2_email',
        'cp3_name', 'cp3_jabatan', 'cp3_hp', 'cp3_email',
        'internal_pic', 'is_hot_prospect',
    ];

    protected $casts = [
        'nilai_pekerjaan' => 'integer',
        'real_value'      => 'integer',
        'tanggal_mulai'   => 'date',
        'tanggal_selesai' => 'date',
        'is_hot_prospect' => 'boolean',
    ];

    public const INDUSTRY_CATEGORIES = [
        'Coal & Mineral Mine',
        'Fertilizer & Petrochemical',
        'Oil & Gas',
        'Utility & Power Generation',
        'Palm Oil',
    ];

    public function pipelineDocuments(): HasMany
    {
        return $this->hasMany(PipelineDocument::class);
    }

    public function pipelineComments(): HasMany
    {
        return $this->hasMany(PipelineComment::class)->latest();
    }

    public function isOverdue(): bool
    {
        if (!$this->tanggal_selesai || $this->status === 'Done') return false;
        return $this->tanggal_selesai->isPast();
    }

    public function isDueSoon(int $days = 7): bool
    {
        if (!$this->tanggal_selesai || $this->status === 'Done') return false;
        return !$this->tanggal_selesai->isPast() && $this->tanggal_selesai->diffInDays(now()) <= $days;
    }

    public function daysUntilDeadline(): ?int
    {
        if (!$this->tanggal_selesai) return null;
        return (int) now()->startOfDay()->diffInDays($this->tanggal_selesai->startOfDay(), false);
    }

    public function getNilaiRupiahAttribute(): string
    {
        if (!$this->nilai_pekerjaan) return '-';
        return 'Rp ' . number_format($this->nilai_pekerjaan, 0, ',', '.');
    }

    public function getRealValueRupiahAttribute(): string
    {
        if (!$this->real_value) return '-';
        return 'Rp ' . number_format($this->real_value, 0, ',', '.');
    }
}
