<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ActivityLog extends Model
{
    protected $fillable = [
        'user_id', 'user_name', 'action', 'subject_type', 'subject_label', 'description',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Helper untuk catat activity dengan mudah
     */
    public static function record(string $action, string $subjectType, string $subjectLabel, ?string $description = null): void
    {
        $user = auth()->user();
        static::create([
            'user_id'       => $user?->id,
            'user_name'     => $user?->name ?? 'System',
            'action'        => $action,
            'subject_type'  => $subjectType,
            'subject_label' => $subjectLabel,
            'description'   => $description,
        ]);
    }
}
