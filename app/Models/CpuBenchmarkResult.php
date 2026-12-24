<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CpuBenchmarkResult extends Model
{
    protected $fillable = [
        'cpu_id',
        'benchmark_source_id',
        'benchmark_key',
        'benchmark_name',
        'benchmark_version',
        'metric_key',
        'metric_name',
        'test_name',
        'score',
        'unit',
        'sample_count',
        'external_id',
        'source_url',
        'tested_at',
        'collected_at',
        'raw_data',
    ];

    protected function casts(): array
    {
        return [
            'score' => 'decimal:6',
            'tested_at' => 'datetime',
            'collected_at' => 'datetime',
            'raw_data' => 'array',
        ];
    }

    public function cpu(): BelongsTo
    {
        return $this->belongsTo(Cpu::class);
    }

    public function source(): BelongsTo
    {
        return $this->belongsTo(
            BenchmarkSource::class,
            'benchmark_source_id'
        );
    }
}