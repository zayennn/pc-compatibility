<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BenchmarkSyncLog extends Model
{
    protected $fillable = [
        'benchmark_source_id',
        'hardware_type',
        'status',
        'fetched_count',
        'matched_count',
        'created_count',
        'updated_count',
        'unmatched_count',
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
            BenchmarkSource::class,
            'benchmark_source_id'
        );
    }
}