<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Gpu extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'manufacturer',
        'category',
        'architecture',
        'vram_gb',
        'memory_type',
        'memory_bus_bit',
        'memory_bandwidth_gbps',
        'base_clock_mhz',
        'boost_clock_mhz',
        'tdp_w',
        'fp32_tflops',
        'is_integrated',
        'unified_memory',
        'is_verified',
        'release_date',
        'aliases',
        'specs',
    ];

    protected function casts(): array
    {
        return [
            'vram_gb' => 'decimal:2',
            'memory_bandwidth_gbps' => 'decimal:2',
            'base_clock_mhz' => 'decimal:2',
            'boost_clock_mhz' => 'decimal:2',
            'fp32_tflops' => 'decimal:2',

            'is_integrated' => 'boolean',
            'unified_memory' => 'boolean',
            'is_verified' => 'boolean',

            'release_date' => 'date',

            'aliases' => 'array',
            'specs' => 'array',
        ];
    }

    public function sourceRecords(): HasMany
    {
        return $this->hasMany(
            HardwareSourceRecord::class,
            'hardware_id'
        )->where('hardware_type', 'gpu');
    }

    public function benchmarkResults(): HasMany
    {
        return $this->hasMany(GpuBenchmarkResult::class);
    }
}