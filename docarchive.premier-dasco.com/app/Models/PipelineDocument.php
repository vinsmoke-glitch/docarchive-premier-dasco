<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PipelineDocument extends Model
{
    protected $fillable = [
        'pipeline_id',
        'fase',
        'judul',
        'catatan',
        'file_path',
        'file_name',
        'file_size',
        'uploaded_by',
    ];

    // ── Relationships ──────────────────────────────

    public function pipeline(): BelongsTo
    {
        return $this->belongsTo(Pipeline::class);
    }

    public function uploader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    // ── Accessors ──────────────────────────────────

    /**
     * Ukuran file dalam format human-readable (KB / MB)
     */
    public function getFileSizeHumanAttribute(): string
    {
        $size = $this->file_size;
        if ($size < 1024)       return $size . ' B';
        if ($size < 1048576)    return round($size / 1024, 1) . ' KB';
        return round($size / 1048576, 1) . ' MB';
    }

    /**
     * Bootstrap icon class sesuai ekstensi file
     */
    public function getFileIconAttribute(): string
    {
        $ext = strtolower(pathinfo($this->file_name, PATHINFO_EXTENSION));

        return match($ext) {
            'pdf'              => 'bi-file-earmark-pdf-fill text-danger',
            'doc', 'docx'      => 'bi-file-earmark-word-fill text-primary',
            'xls', 'xlsx'      => 'bi-file-earmark-excel-fill text-success',
            'ppt', 'pptx'      => 'bi-file-earmark-ppt-fill text-warning',
            'jpg', 'jpeg', 'png', 'gif' => 'bi-file-earmark-image-fill text-info',
            'zip', 'rar'       => 'bi-file-earmark-zip-fill text-secondary',
            default            => 'bi-file-earmark-fill text-muted',
        };
    }
}
