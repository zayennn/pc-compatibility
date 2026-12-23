<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HardwareSourceRecord extends Model
{
    protected $fillable = [
        'hardware_source_id',
        'hardware_type',
        'hardware_id',
        'external_id',
        'external_url',
        'raw_data',
        'last_synced_at',
    ];

    protected function casts(): array
    {
        return [
            'raw_data' => 'array',
            'last_synced_at' => 'datetime',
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