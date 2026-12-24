<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Cpu extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'manufacturer',
        'segment',
        'architecture',
        'socket',
        'cores',
        'threads',
        'base_clock_mhz',
        'boost_clock_mhz',
        'tdp_w',
        'release_date',
        'specs',
    ];

    protected function casts(): array
    {
        return [
            'base_clock_mhz' => 'decimal:2',
            'boost_clock_mhz' => 'decimal:2',
            'release_date' => 'date',
            'specs' => 'array',
        ];
    }

    public function sourceRecords(): HasMany
    {
        return $this->hasMany(
            HardwareSourceRecord::class,
            'hardware_id'
        )->where('hardware_type', 'cpu');
    }

    public function benchmarkResults(): HasMany
    {
        return $this->hasMany(CpuBenchmarkResult::class);
    }
}