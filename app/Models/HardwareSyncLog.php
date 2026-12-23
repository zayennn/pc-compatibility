<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HardwareSyncLog extends Model
{
    protected $fillable = [
        'hardware_source_id',
        'hardware_type',
        'status',
        'fetched_count',
        'created_count',
        'updated_count',
        'failed_count',
        'error_message',
        'started_at',
        'finished_at',
    ];

    protected function casts(): array
    {
        return [
            'started_at' => 'datetime',
            'finished_at' => 'datetime',
        ];
    }

    public function source(): BelongsTo
    {
        return $this->belongsTo(
            HardwareSource::class,
            'hardware_source_id'
        );
    }
}