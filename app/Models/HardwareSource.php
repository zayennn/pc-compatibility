<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class HardwareSource extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'base_url',
        'license',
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

    public function records(): HasMany
    {
        return $this->hasMany(
            HardwareSourceRecord::class
        );
    }

    public function syncLogs(): HasMany
    {
        return $this->hasMany(
            HardwareSyncLog::class
        );
    }
}