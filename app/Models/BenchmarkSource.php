<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BenchmarkSource extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'website',
        'base_url',
        'license',
        'license_url',
        'is_active',
        'settings',
        'last_synced_at',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'settings' => 'array',
            'last_synced_at' => 'datetime',
        ];
    }

    public function cpuResults(): HasMany
    {
        return $this->hasMany(CpuBenchmarkResult::class);
    }

    public function gpuResults(): HasMany
    {
        return $this->hasMany(GpuBenchmarkResult::class);
    }

    public function syncLogs(): HasMany
    {
        return $this->hasMany(BenchmarkSyncLog::class);
    }
}