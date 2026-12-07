<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProjectFile extends Model
{
    protected $fillable = ['original_name', 'path', 'size'];

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function getReadableSizeAttribute(): string
    {
        $mb = $this->size / 1048576;

        return $mb >= 1 ? round($mb, 1) . ' MB' : max(1, round($this->size / 1024)) . ' KB';
    }
}
