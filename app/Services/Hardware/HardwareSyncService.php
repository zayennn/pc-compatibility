<?php

namespace App\Services\Hardware;

use App\Models\Cpu;
use App\Models\Gpu;
use App\Models\HardwareSource;
use App\Models\HardwareSourceRecord;
use App\Models\HardwareSyncLog;
use App\Services\Hardware\Providers\OpenGpuDbProvider;
use App\Services\Hardware\Providers\TechApiProvider;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Throwable;

class HardwareSyncService
{
    public function __construct(
        protected TechApiProvider $techApi,
        protected OpenGpuDbProvider $openGpuDb
    ) {}

    /*
    |--------------------------------------------------------------------------
    | Source Registration
    |--------------------------------------------------------------------------
    */

    public function registerSources(): void
    {
        $techApi = HardwareSource::firstOrCreate(
            ['slug' => 'techapi'],
            [
                'name' => 'TechAPI',
                'base_url' => config('hardware.techapi.base_url'),
                'license' => 'CC-BY-SA 4.0',
                'is_active' => true,
            ]
        );

        $techApi->update([
            'name' => 'TechAPI',
            'base_url' => config('hardware.techapi.base_url'),
            'license' => 'CC-BY-SA 4.0',
        ]);

        $openGpuDb = HardwareSource::firstOrCreate(
            ['slug' => 'open-gpu-db'],
            [
                'name' => 'Open GPU DB',
                'base_url' => config('hardware.open_gpu_db.runtime_url'),
                'license' => 'Apache-2.0 with attributed upstream data',
                'is_active' => true,
            ]
        );

        $openGpuDb->update([
            'name' => 'Open GPU DB',
            'base_url' => config('hardware.open_gpu_db.runtime_url'),
            'license' => 'Apache-2.0 with attributed upstream data',
        ]);

        HardwareSource::firstOrCreate(
            ['slug' => 'techpowerup'],
            [
                'name' => 'TechPowerUp',
                'base_url' => config('hardware.techpowerup.base_url'),
                'license' => 'Access subject to provider terms',
                'is_active' => false,
            ]
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Full TechAPI Synchronization
    |--------------------------------------------------------------------------
    */

    public function syncTechApiResource(
        string $resource,
        ?callable $onProgress = null
    ): array {
        if (!in_array($resource, ['cpus', 'gpus'], true)) {
            throw new \InvalidArgumentException(
                'Resource must be cpus or gpus.'
            );
        }

        $this->registerSources();

        $source = HardwareSource::where('slug', 'techapi')
            ->firstOrFail();

        if (!$source->is_active) {
            throw new \RuntimeException('TechAPI is disabled.');
        }

        $type = $resource === 'cpus' ? 'cpu' : 'gpu';

        $log = HardwareSyncLog::create([
            'hardware_source_id' => $source->id,
            'hardware_type' => $type,
            'status' => 'running',
            'started_at' => now(),
        ]);

        $created = 0;
        $updated = 0;
        $failed = 0;
        $fetched = 0;
        $errors = [];

        try {
            // Fetch the complete provider index.
            $index = $this->techApi->getIndex($resource);

            $results = $index['results'] ?? [];

            if (!is_array($results)) {
                throw new \RuntimeException(
                    "Invalid {$resource} index response."
                );
            }

            $total = count($results);

            // Internal chunking only. Every record is still processed.
            $batchSize = max(
                1,
                (int) config('hardware.sync.batch_size', 100)
            );

            if ($onProgress) {
                $onProgress(0, $total);
            }

            foreach (array_chunk($results, $batchSize) as $batch) {
                foreach ($batch as $item) {
                    $fetched++;

                    $slug = $item['slug'] ?? null;

                    try {
                        if (!$slug) {
                            throw new \RuntimeException(
                                'Hardware slug is missing from provider index.'
                            );
                        }

                        DB::transaction(function () use (
                            $resource,
                            $source,
                            $item,
                            $slug,
                            &$created,
                            &$updated
                        ) {
                            $detail = $this->techApi->getDetail(
                                $resource,
                                $slug
                            );

                            if ($resource === 'cpus') {
                                $wasCreated = $this->saveCpu(
                                    $detail,
                                    $source,
                                    $item
                                );
                            } else {
                                $wasCreated = $this->saveGpu(
                                    $detail,
                                    $source,
                                    $item
                                );
                            }

                            if ($wasCreated) {
                                $created++;
                            } else {
                                $updated++;
                            }
                        });

                    } catch (Throwable $exception) {
                        $failed++;

                        $errors[] = [
                            'slug' => $slug ?? 'unknown',
                            'message' => $exception->getMessage(),
                        ];
                    }

                    if ($onProgress) {
                        $onProgress($fetched, $total);
                    }
                }
            }

            // Remove old offset settings. Full sync no longer uses offsets.
            $settings = $source->settings ?? [];

            unset(
                $settings['cpus_offset'],
                $settings['gpus_offset']
            );

            $source->settings = $settings;
            $source->last_synced_at = now();
            $source->save();

            $status = $failed > 0 ? 'partial' : 'completed';

            $log->update([
                'status' => $status,
                'fetched_count' => $fetched,
                'created_count' => $created,
                'updated_count' => $updated,
                'failed_count' => $failed,
                'error_message' => $this->formatErrors($errors),
                'finished_at' => now(),
            ]);

            return [
                'source' => 'TechAPI',
                'resource' => $resource,
                'total_available' => $total,
                'processed' => $fetched,
                'created' => $created,
                'updated' => $updated,
                'failed' => $failed,
                'status' => $status,
                'errors' => $errors,
            ];

        } catch (Throwable $exception) {
            $log->update([
                'status' => 'failed',
                'fetched_count' => $fetched,
                'created_count' => $created,
                'updated_count' => $updated,
                'failed_count' => $failed,
                'error_message' => $exception->getMessage(),
                'finished_at' => now(),
            ]);

            throw $exception;
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Save CPU
    |--------------------------------------------------------------------------
    */

    protected function saveCpu(
        array $data,
        HardwareSource $source,
        array $indexItem
    ): bool {
        $name = $data['name'] ?? $indexItem['name'] ?? null;

        if (!$name) {
            throw new \RuntimeException('CPU name is missing.');
        }

        $slug = $indexItem['slug'] ?? Str::slug($name);

        $attributes = [
            'name' => $name,
            'slug' => $slug,

            'manufacturer' => data_get(
                $data,
                'manufacturer.name'
            ),

            'segment' => $data['segment'] ?? null,

            'architecture' => $data['architecture'] ?? null,

            'socket' => $data['socket'] ?? null,

            'cores' => $data['cores']
                ?? $data['core_count']
                ?? null,

            'threads' => $data['threads']
                ?? $data['thread_count']
                ?? null,

            'base_clock_mhz' => $this->clockToMhz(
                $data['base_clock_mhz']
                    ?? $data['base_clock']
                    ?? null
            ),

            'boost_clock_mhz' => $this->clockToMhz(
                $data['boost_clock_mhz']
                    ?? $data['boost_clock']
                    ?? null
            ),

            'tdp_w' => $data['tdp_w']
                ?? $data['tdp']
                ?? null,

            'release_date' => $this->safeDate(
                $data['release_date'] ?? null
            ),

            'specs' => $data,
        ];

        $cpu = Cpu::firstOrNew([
            'slug' => $slug,
        ]);

        $wasCreated = !$cpu->exists;

        $cpu->fill(
            $this->removeNullValues($attributes)
        );

        $cpu->save();

        $this->saveSourceRecord(
            $source,
            'cpu',
            $cpu->id,
            (string) ($data['id'] ?? $slug),
            $data,
            config('hardware.techapi.base_url')
                . "/v1/cpus/{$slug}/index.json"
        );

        return $wasCreated;
    }

    /*
    |--------------------------------------------------------------------------
    | Save GPU
    |--------------------------------------------------------------------------
    */

    protected function saveGpu(
        array $data,
        HardwareSource $source,
        array $indexItem
    ): bool {
        $name = $data['name'] ?? $indexItem['name'] ?? null;

        if (!$name) {
            throw new \RuntimeException('GPU name is missing.');
        }

        $slug = $indexItem['slug'] ?? Str::slug($name);

        $category = $this->detectGpuCategory(
            $name,
            $slug
        );

        $attributes = [
            'name' => $name,
            'slug' => $slug,

            'manufacturer' => data_get(
                $data,
                'manufacturer.name'
            ),

            'category' => $category,

            'architecture' => $data['architecture'] ?? null,

            'vram_gb' => $data['memory_gb'] ?? null,

            'memory_type' => $data['memory_type'] ?? null,

            'memory_bus_bit' => $data['memory_bus_bit'] ?? null,

            'memory_bandwidth_gbps' =>
                $data['memory_bandwidth_gbps'] ?? null,

            'base_clock_mhz' => $data['base_clock_mhz'] ?? null,

            'boost_clock_mhz' => $data['boost_clock_mhz'] ?? null,

            'tdp_w' => $data['tdp_w'] ?? null,

            'fp32_tflops' => $data['fp32_tflops'] ?? null,

            'is_integrated' => $category === 'integrated',

            'unified_memory' => false,

            'is_verified' => (bool) ($data['verified'] ?? false),

            'release_date' => $this->safeDate(
                $data['release_date'] ?? null
            ),

            'aliases' => $data['aliases'] ?? [],

            'specs' => $data,
        ];

        $gpu = Gpu::firstOrNew([
            'slug' => $slug,
        ]);

        $wasCreated = !$gpu->exists;

        $gpu->fill(
            $this->removeNullValues($attributes)
        );

        $gpu->save();

        $this->saveSourceRecord(
            $source,
            'gpu',
            $gpu->id,
            (string) ($data['id'] ?? $slug),
            $data,
            config('hardware.techapi.base_url')
                . "/v1/gpus/{$slug}/index.json"
        );

        return $wasCreated;
    }

    /*
    |--------------------------------------------------------------------------
    | Open GPU DB Full Synchronization
    |--------------------------------------------------------------------------
    */

    public function syncOpenGpuDb(): array
    {
        $this->registerSources();

        $source = HardwareSource::where('slug', 'open-gpu-db')
            ->firstOrFail();

        if (!$source->is_active) {
            throw new \RuntimeException('Open GPU DB is disabled.');
        }

        $log = HardwareSyncLog::create([
            'hardware_source_id' => $source->id,
            'hardware_type' => 'gpu',
            'status' => 'running',
            'started_at' => now(),
        ]);

        $created = 0;
        $updated = 0;
        $failed = 0;
        $errors = [];

        try {
            $catalog = $this->openGpuDb->getCatalog();

            $items = $catalog['gpus'] ?? [];

            if (!is_array($items)) {
                throw new \RuntimeException(
                    'Invalid Open GPU DB catalog response.'
                );
            }

            $total = count($items);

            foreach ($items as $item) {
                try {
                    $name = $item['name'] ?? null;

                    if (!$name) {
                        throw new \RuntimeException(
                            'GPU name is missing.'
                        );
                    }

                    DB::transaction(function () use (
                        $source,
                        $item,
                        $name,
                        &$created,
                        &$updated
                    ) {
                        $slug = Str::slug($name);

                        $category = $this->detectGpuCategory(
                            $name,
                            $slug
                        );

                        $gpu = Gpu::firstOrNew([
                            'slug' => $slug,
                        ]);

                        $wasCreated = !$gpu->exists;

                        $attributes = [
                            'name' => $name,
                            'slug' => $slug,

                            'manufacturer' => isset($item['vendor'])
                                ? Str::upper($item['vendor'])
                                : null,

                            'category' => $category,

                            'vram_gb' => $item['vram_gb'] ?? null,

                            'memory_bandwidth_gbps' =>
                                $item['bandwidth_gbps'] ?? null,

                            'is_integrated' =>
                                $category === 'integrated',

                            'unified_memory' =>
                                (bool) ($item['unified_memory'] ?? false),

                            'aliases' => $item['aliases'] ?? [],

                            'specs' => $item,
                        ];

                        $gpu->fill(
                            $this->removeNullValues($attributes)
                        );

                        $gpu->save();

                        $this->saveSourceRecord(
                            $source,
                            'gpu',
                            $gpu->id,
                            $slug,
                            $item,
                            config('hardware.open_gpu_db.runtime_url')
                        );

                        if ($wasCreated) {
                            $created++;
                        } else {
                            $updated++;
                        }
                    });

                } catch (Throwable $exception) {
                    $failed++;

                    $errors[] = [
                        'slug' => $item['name'] ?? 'unknown',
                        'message' => $exception->getMessage(),
                    ];
                }
            }

            $status = $failed > 0 ? 'partial' : 'completed';

            $source->last_synced_at = now();
            $source->save();

            $log->update([
                'status' => $status,
                'fetched_count' => $total,
                'created_count' => $created,
                'updated_count' => $updated,
                'failed_count' => $failed,
                'error_message' => $this->formatErrors($errors),
                'finished_at' => now(),
            ]);

            return [
                'source' => 'Open GPU DB',
                'resource' => 'gpus',
                'total_available' => $total,
                'processed' => $total,
                'created' => $created,
                'updated' => $updated,
                'failed' => $failed,
                'status' => $status,
                'errors' => $errors,
            ];

        } catch (Throwable $exception) {
            $log->update([
                'status' => 'failed',
                'error_message' => $exception->getMessage(),
                'finished_at' => now(),
            ]);

            throw $exception;
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Source Record
    |--------------------------------------------------------------------------
    */

    protected function saveSourceRecord(
        HardwareSource $source,
        string $type,
        int $hardwareId,
        string $externalId,
        array $rawData,
        ?string $url = null
    ): void {
        HardwareSourceRecord::updateOrCreate(
            [
                'hardware_source_id' => $source->id,
                'hardware_type' => $type,
                'external_id' => $externalId,
            ],
            [
                'hardware_id' => $hardwareId,
                'external_url' => $url,
                'raw_data' => $rawData,
                'last_synced_at' => now(),
            ]
        );
    }

    /*
    |--------------------------------------------------------------------------
    | GPU Category Detection
    |--------------------------------------------------------------------------
    */

    public function detectGpuCategory(
        string $name,
        string $slug = ''
    ): string {
        $value = Str::lower($name . ' ' . $slug);

        // Workstation and data-center GPUs.
        $workstationPatterns = [
            'workstation',
            'quadro',
            'radeon pro',
            'firepro',
            'firegl',
            'arc pro',
            'rtx pro',
            'rtx a',
            'tesla',
            'instinct',
            'data center',
            'datacenter',
            'grid ',
            'a100',
            'a800',
            'h100',
            'h200',
            'h800',
            'b100',
            'b200',
            'mi100',
            'mi200',
            'mi250',
            'mi300',
            'mi325',
            'mi350',
        ];

        foreach ($workstationPatterns as $pattern) {
            if (str_contains($value, $pattern)) {
                return 'workstation';
            }
        }

        // Mobile GPUs.
        $laptopPatterns = [
            'mobile',
            'laptop',
            'notebook',
            'max-q',
            'max q',
        ];

        foreach ($laptopPatterns as $pattern) {
            if (str_contains($value, $pattern)) {
                return 'laptop';
            }
        }

        // Integrated GPUs.
        $integratedPatterns = [
            'integrated',
            'uhd graphics',
            'iris xe',
            'iris plus',
            'iris graphics',
            'radeon graphics',
            'radeon 610m',
            'radeon 680m',
            'radeon 740m',
            'radeon 760m',
            'radeon 780m',
            'radeon 880m',
            'radeon 890m',
            'apple m1',
            'apple m2',
            'apple m3',
            'apple m4',
            'apple m5',
        ];

        foreach ($integratedPatterns as $pattern) {
            if (str_contains($value, $pattern)) {
                return 'integrated';
            }
        }

        return 'desktop';
    }

    /*
    |--------------------------------------------------------------------------
    | Helpers
    |--------------------------------------------------------------------------
    */

    protected function safeDate(?string $value): ?string
    {
        if (!$value) {
            return null;
        }

        try {
            return Carbon::parse($value)->toDateString();
        } catch (Throwable) {
            return null;
        }
    }

    protected function clockToMhz(mixed $value): ?float
    {
        if (!is_numeric($value)) {
            return null;
        }

        $number = (float) $value;

        return $number > 0 && $number < 100
            ? $number * 1000
            : $number;
    }

    protected function removeNullValues(array $attributes): array
    {
        return array_filter(
            $attributes,
            fn ($value) => $value !== null
        );
    }

    protected function formatErrors(array $errors): ?string
    {
        if (empty($errors)) {
            return null;
        }

        return json_encode(
            array_slice($errors, 0, 100),
            JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES
        );
    }
}