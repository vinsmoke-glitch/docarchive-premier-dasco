<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PipelineComment extends Model
{
    protected $fillable = ['pipeline_id', 'user_id', 'content'];

    public function pipeline(): BelongsTo { return $this->belongsTo(Pipeline::class); }
    public function user(): BelongsTo     { return $this->belongsTo(User::class); }
}
