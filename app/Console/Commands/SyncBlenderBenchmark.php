<?php

namespace App\Console\Commands;

use App\Models\BenchmarkSource;
use App\Models\BenchmarkSyncLog;
use App\Services\Benchmarks\BenchmarkMatchingService;
use App\Services\Benchmarks\BlenderOpenDataProvider;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Throwable;

class SyncBlenderBenchmark extends Command
{
    protected $signature = 'benchmark:sync-blender
        {archive=storage/app/benchmarks/opendata-latest.zip : Path to Blender Open Data ZIP archive}
        {--dry-run : Preview matching without writing benchmark results}
        {--limit=0 : Maximum number of JSONL records to process; 0 means unlimited}
        {--chunk-size=500 : Number of benchmark rows per database batch}';

    protected $description = 'Import CPU and GPU benchmark samples from Blender Open Data.';

    private const SOURCE_SLUG = 'blender-open-data';

    private const BENCHMARK_KEY = 'blender';

    private const BENCHMARK_NAME = 'Blender Open Data';

    private const METRIC_KEY = 'render_time_no_sync';

    private const METRIC_NAME = 'Render Time (No Sync)';

    private const UNIT = 'seconds';

    private const SOURCE_URL = 'https://opendata.blender.org/';

    private const GPU_BACKENDS = [
        'CUDA',
        'OPTIX',
        'HIP',
        'METAL',
        'ONEAPI',
        'OPENCL',
        'VULKAN',
        'LEVEL_ZERO',
    ];

    private const MAX_DIAGNOSTIC_EXAMPLES = 5;

    private const MAX_DEVICE_FREQUENCIES = 100;

    public function handle(
        BlenderOpenDataProvider $provider,
        BenchmarkMatchingService $matchingService
    ): int {
        $archivePath = $this->resolveArchivePath(
            (string) $this->argument('archive')
        );

        if (! is_file($archivePath)) {
            $this->error("Archive not found: {$archivePath}");

            return self::FAILURE;
        }

        $dryRun = (bool) $this->option('dry-run');
        $limit = max(0, (int) $this->option('limit'));
        $chunkSize = max(1, (int) $this->option('chunk-size'));

        $source = null;
        $syncLog = null;

        if (! $dryRun) {
            $source = $this->resolveBenchmarkSource();

            $syncLog = BenchmarkSyncLog::create([
                'benchmark_source_id' => $source->id,
                'hardware_type' => 'both',
                'status' => 'running',
                'started_at' => now(),
            ]);
        }

        $stats = [
            'fetched' => 0,
            'matched' => 0,
            'created' => 0,
            'updated' => 0,
            'unmatched' => 0,
            'failed' => 0,
            'cpu' => 0,
            'gpu' => 0,

            'unmatched_reasons' => [],
            'failed_reasons' => [],

            'examples' => [
                'unmatched' => [],
                'failed' => [],
            ],

            // Frequency counters for hardware matching diagnostics.
            'device_frequencies' => [
                'unknown_hardware' => [],
                'ambiguous_hardware' => [],
            ],
        ];

        $cpuRows = [];
        $gpuRows = [];

        $processedRecords = 0;
        $lastProgressAt = 0;

        $this->newLine();
        $this->info('Starting Blender Open Data synchronization.');
        $this->line("Archive: {$archivePath}");
        $this->line('Mode: '.($dryRun ? 'DRY RUN' : 'IMPORT'));
        $this->line('Chunk size: '.$chunkSize);

        $this->line(
            'Record limit: '.($limit === 0 ? 'Unlimited' : $limit)
        );

        $this->newLine();

        try {
            foreach ($provider->records($archivePath) as $item) {
                $record = $item['record'] ?? null;
                $recordLine = (int) ($item['line'] ?? 0);

                if (! is_array($record)) {
                    $this->recordDiagnostic(
                        $stats,
                        'failed',
                        'invalid_record',
                        ['record_line' => $recordLine]
                    );

                    $processedRecords++;

                    if ($limit > 0 && $processedRecords >= $limit) {
                        break;
                    }

                    continue;
                }

                $recordData = $record['data'] ?? null;

                if (! is_array($recordData)) {
                    $this->recordDiagnostic(
                        $stats,
                        'failed',
                        'invalid_data_container',
                        [
                            'record_line' => $recordLine,
                            'record_id' => $record['id'] ?? null,
                        ]
                    );

                    $processedRecords++;

                    if ($limit > 0 && $processedRecords >= $limit) {
                        break;
                    }

                    continue;
                }

                /*
                 * FORMAT DETECTION
                 *
                 * Legacy format:
                 * data = {
                 *     blender_version: [],
                 *     device_info: [],
                 *     scenes: [],
                 *     system_info: [],
                 *     timestamp: ""
                 * }
                 *
                 * Modern format:
                 * data = [
                 *     0 => [benchmark entry],
                 *     1 => [benchmark entry]
                 * ]
                 */

                if ($this->isLegacyFormat($recordData)) {
                    $this->processLegacyRecord(
                        record: $record,
                        recordData: $recordData,
                        recordLine: $recordLine,
                        sourceId: $source?->id,
                        matchingService: $matchingService,
                        stats: $stats,
                        cpuRows: $cpuRows,
                        gpuRows: $gpuRows,
                        chunkSize: $chunkSize,
                        dryRun: $dryRun
                    );
                } elseif (array_is_list($recordData)) {
                    foreach ($recordData as $dataIndex => $data) {
                        $stats['fetched']++;

                        if (! is_array($data)) {
                            $this->recordDiagnostic(
                                $stats,
                                'failed',
                                'invalid_data_entry',
                                [
                                    'record_line' => $recordLine,
                                    'record_id' => $record['id'] ?? null,
                                    'data_index' => $dataIndex,
                                ]
                            );

                            continue;
                        }

                        $result = $this->processBenchmarkData(
                            record: $record,
                            data: $data,
                            dataIndex: $dataIndex,
                            sampleKey: (string) $dataIndex,
                            recordLine: $recordLine,
                            sourceId: $source?->id,
                            matchingService: $matchingService
                        );

                        $this->handleProcessingResult(
                            result: $result,
                            recordLine: $recordLine,
                            dataIndex: $dataIndex,
                            stats: $stats,
                            cpuRows: $cpuRows,
                            gpuRows: $gpuRows,
                            chunkSize: $chunkSize,
                            dryRun: $dryRun
                        );
                    }
                } else {
                    $stats['fetched']++;

                    $this->recordDiagnostic(
                        $stats,
                        'failed',
                        'unsupported_data_structure',
                        [
                            'record_line' => $recordLine,
                            'record_id' => $record['id'] ?? null,
                            'data_keys' => array_keys($recordData),
                        ]
                    );
                }

                $processedRecords++;

                if ($limit > 0 && $processedRecords >= $limit) {
                    break;
                }

                if ($stats['fetched'] - $lastProgressAt >= 10000) {
                    $this->printProgress($stats);

                    $lastProgressAt = $stats['fetched'];
                }
            }

            // Flush remaining CPU samples.
            [$created, $updated] = $this->flushRows(
                'cpu_benchmark_results',
                $cpuRows,
                $dryRun
            );

            $stats['created'] += $created;
            $stats['updated'] += $updated;

            // Flush remaining GPU samples.
            [$created, $updated] = $this->flushRows(
                'gpu_benchmark_results',
                $gpuRows,
                $dryRun
            );

            $stats['created'] += $created;
            $stats['updated'] += $updated;

            if (! $dryRun && $syncLog !== null) {
                $syncLog->update([
                    'status' => 'completed',
                    'fetched_count' => $stats['fetched'],
                    'matched_count' => $stats['matched'],
                    'created_count' => $stats['created'],
                    'updated_count' => $stats['updated'],
                    'unmatched_count' => $stats['unmatched'],
                    'failed_count' => $stats['failed'],
                    'finished_at' => now(),
                ]);

                $source->update([
                    'last_synced_at' => now(),
                ]);
            }

            $this->printSummary($stats, $dryRun);

            return self::SUCCESS;
        } catch (Throwable $exception) {
            if (! $dryRun && $syncLog !== null) {
                $syncLog->update([
                    'status' => 'failed',
                    'fetched_count' => $stats['fetched'],
                    'matched_count' => $stats['matched'],
                    'created_count' => $stats['created'],
                    'updated_count' => $stats['updated'],
                    'unmatched_count' => $stats['unmatched'],
                    'failed_count' => $stats['failed'] + 1,
                    'error_message' => mb_substr(
                        $exception->getMessage(),
                        0,
                        5000
                    ),
                    'finished_at' => now(),
                ]);
            }

            $this->newLine();
            $this->error('Blender benchmark synchronization failed.');
            $this->error($exception->getMessage());

            return self::FAILURE;
        }
    }

    /**
     * Determine whether the data uses the legacy Blender format.
     */
    private function isLegacyFormat(array $data): bool
    {
        return array_key_exists('blender_version', $data)
            && array_key_exists('device_info', $data)
            && array_key_exists('scenes', $data);
    }

    /**
     * Process a legacy record containing multiple scenes.
     */
    private function processLegacyRecord(
        array $record,
        array $recordData,
        int $recordLine,
        ?int $sourceId,
        BenchmarkMatchingService $matchingService,
        array &$stats,
        array &$cpuRows,
        array &$gpuRows,
        int $chunkSize,
        bool $dryRun
    ): void {
        $scenes = $recordData['scenes'] ?? null;

        if (! is_array($scenes) || $scenes === []) {
            $stats['fetched']++;

            $this->recordDiagnostic(
                $stats,
                'failed',
                'invalid_scenes',
                [
                    'record_line' => $recordLine,
                    'record_id' => $record['id'] ?? null,
                ]
            );

            return;
        }

        foreach ($scenes as $sceneIndex => $sceneEntry) {
            $stats['fetched']++;

            if (! is_array($sceneEntry)) {
                $this->recordDiagnostic(
                    $stats,
                    'failed',
                    'invalid_scene_entry',
                    [
                        'record_line' => $recordLine,
                        'record_id' => $record['id'] ?? null,
                        'scene_index' => $sceneIndex,
                    ]
                );

                continue;
            }

            $sceneStats = $sceneEntry['stats'] ?? null;

            if (! is_array($sceneStats)) {
                $this->recordDiagnostic(
                    $stats,
                    'failed',
                    'invalid_stats',
                    [
                        'record_line' => $recordLine,
                        'record_id' => $record['id'] ?? null,
                        'scene_index' => $sceneIndex,
                    ]
                );

                continue;
            }

            $sceneName = $sceneEntry['name']
                ?? (is_string($sceneIndex) ? $sceneIndex : null);

            $sceneOverride = [
                'name' => is_string($sceneName)
                    ? $sceneName
                    : 'unknown-scene-'.$sceneIndex,
            ];

            $data = $recordData;

            $data['stats'] = $sceneStats;
            $data['scene'] = $sceneOverride;

            $result = $this->processBenchmarkData(
                record: $record,
                data: $data,
                dataIndex: 0,
                sampleKey: 'legacy:'.$sceneIndex.':'.$sceneOverride['name'],
                recordLine: $recordLine,
                sourceId: $sourceId,
                matchingService: $matchingService,
                sceneOverride: $sceneOverride
            );

            $this->handleProcessingResult(
                result: $result,
                recordLine: $recordLine,
                dataIndex: 'legacy:'.$sceneIndex,
                stats: $stats,
                cpuRows: $cpuRows,
                gpuRows: $gpuRows,
                chunkSize: $chunkSize,
                dryRun: $dryRun
            );
        }
    }

    /**
     * Handle matched, unmatched, and failed benchmark entries.
     */
    private function handleProcessingResult(
        array $result,
        int $recordLine,
        int|string $dataIndex,
        array &$stats,
        array &$cpuRows,
        array &$gpuRows,
        int $chunkSize,
        bool $dryRun
    ): void {
        if ($result['status'] === 'failed') {
            $this->recordDiagnostic(
                $stats,
                'failed',
                $result['reason'],
                $result['context']
            );

            return;
        }

        if ($result['status'] === 'unmatched') {
            // Collect frequency data for unknown and ambiguous hardware.
            $this->recordDeviceFrequency(
                $stats,
                $result['reason'],
                $result['context']
            );

            $this->recordDiagnostic(
                $stats,
                'unmatched',
                $result['reason'],
                $result['context']
            );

            return;
        }

        if ($result['status'] !== 'matched') {
            $this->recordDiagnostic(
                $stats,
                'failed',
                'unexpected_processing_status',
                [
                    'record_line' => $recordLine,
                    'data_index' => $dataIndex,
                    'status' => $result['status'] ?? null,
                ]
            );

            return;
        }

        $stats['matched']++;

        if ($result['hardware_type'] === 'cpu') {
            $stats['cpu']++;

            $cpuRows[] = $result['row'];

            if (count($cpuRows) >= $chunkSize) {
                [$created, $updated] = $this->flushRows(
                    'cpu_benchmark_results',
                    $cpuRows,
                    $dryRun
                );

                $stats['created'] += $created;
                $stats['updated'] += $updated;

                $cpuRows = [];
            }

            return;
        }

        if ($result['hardware_type'] === 'gpu') {
            $stats['gpu']++;

            $gpuRows[] = $result['row'];

            if (count($gpuRows) >= $chunkSize) {
                [$created, $updated] = $this->flushRows(
                    'gpu_benchmark_results',
                    $gpuRows,
                    $dryRun
                );

                $stats['created'] += $created;
                $stats['updated'] += $updated;

                $gpuRows = [];
            }
        }
    }

    /**
     * Count how frequently an unknown or ambiguous device appears.
     *
     * The normalized key prevents casing and whitespace differences
     * from creating separate entries.
     */
    private function recordDeviceFrequency(
        array &$stats,
        string $reason,
        array $context
    ): void {
        if (! in_array($reason, [
            'unknown_hardware',
            'ambiguous_hardware',
        ], true)) {
            return;
        }

        $deviceName = $context['device_name'] ?? null;
        $backend = $context['backend'] ?? null;

        if (
            ! is_string($deviceName)
            || trim($deviceName) === ''
            || ! is_string($backend)
            || trim($backend) === ''
        ) {
            return;
        }

        $deviceName = trim(
            preg_replace('/\s+/u', ' ', $deviceName)
        );

        $backend = strtoupper(trim($backend));

        $normalizedName = mb_strtolower($deviceName);

        $key = $backend.'|'.$normalizedName;

        if (! isset($stats['device_frequencies'][$reason][$key])) {
            $hardwareType = $backend === 'CPU' ? 'CPU' : 'GPU';

            $stats['device_frequencies'][$reason][$key] = [
                'hardware_type' => $hardwareType,
                'backend' => $backend,
                'device_name' => $deviceName,
                'count' => 0,
            ];
        }

        $stats['device_frequencies'][$reason][$key]['count']++;
    }

    /**
     * Resolve the benchmark source record.
     */
    private function resolveBenchmarkSource(): BenchmarkSource
    {
        return BenchmarkSource::updateOrCreate(
            ['slug' => self::SOURCE_SLUG],
            [
                'name' => self::BENCHMARK_NAME,
                'website' => self::SOURCE_URL,
                'base_url' => self::SOURCE_URL,
                'license' => 'CC0 1.0 Universal',
                'license_url' => 'https://creativecommons.org/publicdomain/zero/1.0/',
                'is_active' => true,
                'settings' => [
                    'provider' => 'Blender Open Data',
                    'format' => 'JSONL',
                    'metric' => self::METRIC_KEY,
                    'unit' => self::UNIT,
                    'score_direction' => 'lower_is_better',
                ],
            ]
        );
    }

    /**
     * Process one benchmark sample.
     */
    private function processBenchmarkData(
        array $record,
        array $data,
        int $dataIndex,
        string $sampleKey,
        int $recordLine,
        ?int $sourceId,
        BenchmarkMatchingService $matchingService,
        ?array $sceneOverride = null
    ): array {
        $context = [
            'record_line' => $recordLine,
            'record_id' => $record['id'] ?? null,
            'data_index' => $dataIndex,
            'scene' => $this->extractSceneName($data, $sceneOverride),
        ];

        $deviceInfo = $data['device_info'] ?? null;
        $stats = $data['stats'] ?? null;
        $systemInfo = $data['system_info'] ?? [];

        if (! is_array($deviceInfo)) {
            return [
                'status' => 'failed',
                'reason' => 'invalid_device_info',
                'context' => $context,
            ];
        }

        if (! is_array($stats)) {
            return [
                'status' => 'failed',
                'reason' => 'invalid_stats',
                'context' => $context,
            ];
        }

        if (! is_array($systemInfo)) {
            $systemInfo = [];
        }

        $backendValue = $deviceInfo['device_type'] ?? null;

        if (! is_string($backendValue) || trim($backendValue) === '') {
            return [
                'status' => 'failed',
                'reason' => 'missing_device_type',
                'context' => $context,
            ];
        }

        $backend = strtoupper(trim($backendValue));

        $context['backend'] = $backend;

        $renderTime = $stats['render_time_no_sync'] ?? null;

        if ($renderTime === null || $renderTime === '') {
            $benchmarkResult = $stats['result'] ?? null;

            return [
                'status' => 'failed',
                'reason' => is_string($benchmarkResult)
                    && strtoupper(trim($benchmarkResult)) === 'CRASH'
                    ? 'benchmark_crashed'
                    : 'missing_render_time',
                'context' => array_merge($context, [
                    'available_stats' => array_keys($stats),
                    'benchmark_result' => $benchmarkResult,
                ]),
            ];
        }

        if (! is_numeric($renderTime)) {
            return [
                'status' => 'failed',
                'reason' => 'invalid_render_time',
                'context' => array_merge($context, [
                    'render_time_no_sync' => $renderTime,
                ]),
            ];
        }

        $renderTime = (float) $renderTime;

        if (! is_finite($renderTime) || $renderTime <= 0) {
            return [
                'status' => 'failed',
                'reason' => 'invalid_render_time',
                'context' => array_merge($context, [
                    'render_time_no_sync' => $renderTime,
                ]),
            ];
        }

        if ($backend === 'CPU') {
            $hardwareType = 'cpu';
        } elseif (in_array($backend, self::GPU_BACKENDS, true)) {
            $hardwareType = 'gpu';
        } else {
            return [
                'status' => 'unmatched',
                'reason' => 'unsupported_backend',
                'context' => $context,
            ];
        }

        $deviceExtraction = $this->extractSingleDeviceName(
            $deviceInfo,
            $backend,
            $systemInfo
        );

        if ($deviceExtraction['status'] !== 'matched') {
            return [
                'status' => 'unmatched',
                'reason' => $deviceExtraction['reason'],
                'context' => array_merge(
                    $context,
                    [
                        'device_names' => $deviceExtraction['device_names'] ?? [],
                    ]
                ),
            ];
        }

        $deviceName = $deviceExtraction['name'];

        $context['device_name'] = $deviceName;

        $match = $hardwareType === 'cpu'
            ? $matchingService->matchCpu($deviceName)
            : $matchingService->matchGpu($deviceName);

        if ($match['status'] === 'ambiguous') {
            return [
                'status' => 'unmatched',
                'reason' => 'ambiguous_hardware',
                'context' => $context,
            ];
        }

        if ($match['status'] !== 'matched') {
            return [
                'status' => 'unmatched',
                'reason' => 'unknown_hardware',
                'context' => $context,
            ];
        }

        $blenderVersionData = $data['blender_version'] ?? [];

        $blenderVersion = is_array($blenderVersionData)
            ? (string) (
                $blenderVersionData['version']
                ?? $blenderVersionData['label']
                ?? $blenderVersionData['version_string']
                ?? 'unknown'
            )
            : (is_string($blenderVersionData) && trim($blenderVersionData) !== ''
                ? trim($blenderVersionData)
                : 'unknown');

        $scene = $this->extractSceneName(
            $data,
            $sceneOverride
        );

        $recordId = (string) (
            $record['id'] ?? sha1(json_encode($record, JSON_THROW_ON_ERROR))
        );

        /*
         * Preserve the existing external ID format for modern entries.
         * Legacy entries get a scene-specific suffix because one record
         * can contain multiple scenes.
         */
        $externalId = 'blender:'.$recordId.':'.$sampleKey;
        if (mb_strlen($externalId) > 255) {
            $externalId = 'blender:'.hash(
                'sha256',
                $recordId.':'.$sampleKey
            );
        }

        $testNamePrefix = 'scene:';
        $testNameSuffix = ' | backend:'.$backend;
        $sceneLength = max(
            0,
            150 - mb_strlen($testNamePrefix) - mb_strlen($testNameSuffix)
        );
        $testName = mb_substr(
            $testNamePrefix.mb_substr($scene, 0, $sceneLength).$testNameSuffix,
            0,
            150
        );

        $testedAt = $this->parseTimestamp(
            $data['timestamp']
                ?? $record['timestamp']
                ?? $record['created_at']
                ?? null
        );

        $collectedAt = now();

        $rawData = [
            'record_id' => $recordId,
            'record_line' => $recordLine,
            'data_index' => $dataIndex,
            'sample_key' => $sampleKey,
            'scene' => $scene,
            'backend' => $backend,
            'device_name' => $deviceName,
            'blender_version' => $blenderVersion,
            'render_time_no_sync' => $renderTime,
            'render_time_total' => $stats['total_render_time']
                ?? $stats['pipeline_render_time']
                ?? null,
            'num_cpu_cores' => $systemInfo['num_cpu_cores'] ?? null,
            'num_cpu_threads' => $systemInfo['num_cpu_threads'] ?? null,
            'system' => $systemInfo['system'] ?? null,
            'direction' => 'lower_is_better',
        ];

        $row = [
            ($hardwareType === 'cpu' ? 'cpu_id' : 'gpu_id') => $match['id'],
            'benchmark_source_id' => $sourceId,
            'benchmark_key' => self::BENCHMARK_KEY,
            'benchmark_name' => self::BENCHMARK_NAME,
            'benchmark_version' => mb_substr($blenderVersion, 0, 50),
            'metric_key' => self::METRIC_KEY,
            'metric_name' => self::METRIC_NAME,
            'test_name' => $testName,
            'score' => $renderTime,
            'unit' => self::UNIT,
            'sample_count' => 1,
            'external_id' => $externalId,
            'source_url' => self::SOURCE_URL,
            'tested_at' => $testedAt?->format('Y-m-d H:i:s'),
            'collected_at' => $collectedAt->format('Y-m-d H:i:s'),
            'raw_data' => json_encode(
                $rawData,
                JSON_THROW_ON_ERROR
            ),
            'created_at' => $collectedAt->format('Y-m-d H:i:s'),
            'updated_at' => $collectedAt->format('Y-m-d H:i:s'),
        ];

        return [
            'status' => 'matched',
            'hardware_type' => $hardwareType,
            'row' => $row,
        ];
    }

    /**
     * Extract one identifiable device.
     *
     * Supports both legacy string-based compute_devices and modern
     * object-based compute_devices.
     *
     * Falls back to system_info.devices and cpu_brand when necessary.
     */
    private function extractSingleDeviceName(
        array $deviceInfo,
        string $backend,
        array $systemInfo = []
    ): array {
        $devices = [];

        $computeDevices = $deviceInfo['compute_devices'] ?? [];

        if (is_array($computeDevices)) {
            foreach ($computeDevices as $device) {
                if (is_string($device)) {
                    $this->addDeviceCandidate(
                        $devices,
                        $device,
                        $backend
                    );

                    continue;
                }

                if (! is_array($device)) {
                    continue;
                }

                $type = strtoupper(trim(
                    (string) ($device['type'] ?? $backend)
                ));

                if ($type !== $backend) {
                    continue;
                }

                $this->addDeviceCandidate(
                    $devices,
                    $device['name'] ?? null,
                    $type
                );
            }
        }

        /*
         * Fallback for modern records where compute_devices contains
         * empty device names but system_info.devices has real names.
         */
        if ($devices === []) {
            $systemDevices = $systemInfo['devices'] ?? [];

            if (is_array($systemDevices)) {
                foreach ($systemDevices as $device) {
                    if (! is_array($device)) {
                        continue;
                    }

                    $type = strtoupper(trim(
                        (string) ($device['type'] ?? '')
                    ));

                    if ($type !== $backend) {
                        continue;
                    }

                    $this->addDeviceCandidate(
                        $devices,
                        $device['name'] ?? null,
                        $type
                    );
                }
            }
        }

        /*
         * CPU-specific fallback.
         * Never use cpu_brand for GPU benchmark entries.
         */
        if ($devices === [] && $backend === 'CPU') {
            $this->addDeviceCandidate(
                $devices,
                $systemInfo['cpu_brand'] ?? null,
                'CPU'
            );
        }

        if ($devices === []) {
            return [
                'status' => 'unmatched',
                'reason' => 'missing_hardware_identity',
                'device_names' => [],
            ];
        }

        if (count($devices) > 1) {
            return [
                'status' => 'unmatched',
                'reason' => 'multiple_matching_devices',
                'device_names' => array_values($devices),
            ];
        }

        return [
            'status' => 'matched',
            'name' => array_values($devices)[0],
            'device_names' => array_values($devices),
        ];
    }

    /**
     * Add a valid device candidate while deduplicating identical names.
     */
    private function addDeviceCandidate(
        array &$devices,
        mixed $name,
        string $type
    ): void {
        if (! is_string($name)) {
            return;
        }

        $name = trim($name);

        if ($name === '') {
            return;
        }

        $normalizedName = mb_strtolower(
            preg_replace('/\s+/u', ' ', $name)
        );

        $devices[$normalizedName] = $name;
    }

    /**
     * Record a diagnostic category and retain a small number of examples.
     */
    private function recordDiagnostic(
        array &$stats,
        string $type,
        string $reason,
        array $context = []
    ): void {
        if (! in_array($type, ['unmatched', 'failed'], true)) {
            return;
        }

        $stats[$type]++;

        $reasonKey = $type.'_reasons';

        $stats[$reasonKey][$reason] = (
            $stats[$reasonKey][$reason] ?? 0
        ) + 1;

        if (
            count($stats['examples'][$type][$reason] ?? [])
            < self::MAX_DIAGNOSTIC_EXAMPLES
        ) {
            $stats['examples'][$type][$reason][] = $context;
        }
    }

    /**
     * Extract the scene label from either format.
     */
    private function extractSceneName(
        array $data,
        ?array $sceneOverride = null
    ): string {
        $scene = $sceneOverride ?? ($data['scene'] ?? []);

        if (! is_array($scene)) {
            return 'unknown-scene';
        }

        $name = $scene['label']
            ?? $scene['name']
            ?? $scene['id']
            ?? 'unknown-scene';

        return mb_substr(
            trim((string) $name),
            0,
            200
        );
    }

    /**
     * Parse Blender timestamps safely.
     */
    private function parseTimestamp(mixed $value): ?Carbon
    {
        if ($value === null || $value === '') {
            return null;
        }

        try {
            if (is_numeric($value)) {
                $timestamp = (float) $value;

                if ($timestamp > 999999999999) {
                    $timestamp /= 1000;
                }

                return Carbon::createFromTimestamp(
                    (int) $timestamp
                );
            }

            return Carbon::parse((string) $value);
        } catch (Throwable) {
            return null;
        }
    }

    /**
     * Insert or update a batch of benchmark samples.
     *
     * Returns [created_count, updated_count].
     */
    private function flushRows(
        string $table,
        array $rows,
        bool $dryRun
    ): array {
        if ($rows === []) {
            return [0, 0];
        }

        if ($dryRun) {
            return [0, 0];
        }

        $sourceId = $rows[0]['benchmark_source_id'];

        $externalIds = array_values(array_unique(
            array_column($rows, 'external_id')
        ));

        return DB::transaction(function () use (
            $table,
            $rows,
            $sourceId,
            $externalIds
        ): array {
            $existingIds = DB::table($table)
                ->where('benchmark_source_id', $sourceId)
                ->whereIn('external_id', $externalIds)
                ->pluck('external_id')
                ->all();

            $existingSet = array_fill_keys($existingIds, true);

            $created = 0;
            $updated = 0;

            foreach ($externalIds as $externalId) {
                if (isset($existingSet[$externalId])) {
                    $updated++;
                } else {
                    $created++;
                }
            }

            $hardwareId = $table === 'cpu_benchmark_results'
                ? 'cpu_id'
                : 'gpu_id';

            DB::table($table)->upsert(
                $rows,
                ['benchmark_source_id', 'external_id'],
                [
                    $hardwareId,
                    'benchmark_key',
                    'benchmark_name',
                    'benchmark_version',
                    'metric_key',
                    'metric_name',
                    'test_name',
                    'score',
                    'unit',
                    'sample_count',
                    'source_url',
                    'tested_at',
                    'collected_at',
                    'raw_data',
                    'updated_at',
                ]
            );

            return [$created, $updated];
        }, 3);
    }

    /**
     * Resolve relative archive paths from the Laravel project root.
     */
    private function resolveArchivePath(string $path): string
    {
        if (
            str_starts_with($path, DIRECTORY_SEPARATOR)
            || preg_match('/^[A-Za-z]:[\/\\\\]/', $path)
        ) {
            return $path;
        }

        return base_path($path);
    }

    /**
     * Display progress.
     */
    private function printProgress(array $stats): void
    {
        $this->line(sprintf(
            'Processed entries: %s | Matched: %s | Unmatched: %s | Failed: %s',
            number_format($stats['fetched']),
            number_format($stats['matched']),
            number_format($stats['unmatched']),
            number_format($stats['failed'])
        ));
    }

    /**
     * Display diagnostic breakdown.
     */
    private function printDiagnosticTable(
        string $title,
        array $reasons
    ): void {
        $this->newLine();
        $this->comment($title);

        if ($reasons === []) {
            $this->info('No issues found.');

            return;
        }

        arsort($reasons);

        $rows = [];

        foreach ($reasons as $reason => $count) {
            $rows[] = [
                $reason,
                number_format($count),
            ];
        }

        $this->table(
            ['Reason', 'Count'],
            $rows
        );
    }

    /**
     * Display the most frequently unmatched or ambiguous devices.
     */
    private function printDeviceFrequencies(array $frequencies): void
    {
        $sections = [
            'unknown_hardware' => 'TOP UNKNOWN HARDWARE',
            'ambiguous_hardware' => 'TOP AMBIGUOUS HARDWARE',
        ];

        foreach ($sections as $reason => $title) {
            $this->newLine();
            $this->comment($title);

            $devices = array_values(
                $frequencies[$reason] ?? []
            );

            if ($devices === []) {
                $this->info('No device entries found.');

                continue;
            }

            usort(
                $devices,
                fn (array $a, array $b): int => $b['count'] <=> $a['count']
            );

            $devices = array_slice(
                $devices,
                0,
                self::MAX_DEVICE_FREQUENCIES
            );

            $rows = [];

            foreach ($devices as $index => $device) {
                $rows[] = [
                    $index + 1,
                    $device['hardware_type'],
                    $device['backend'],
                    $device['device_name'],
                    number_format($device['count']),
                ];
            }

            $this->table(
                ['Rank', 'Type', 'Backend', 'Device Name', 'Samples'],
                $rows
            );
        }
    }

    /**
     * Display retained diagnostic examples.
     */
    private function printDiagnosticExamples(array $examples): void
    {
        $this->newLine();
        $this->comment('Diagnostic examples (maximum 5 per category)');

        foreach (['unmatched', 'failed'] as $type) {
            if (empty($examples[$type])) {
                continue;
            }

            $this->line(strtoupper($type));

            foreach ($examples[$type] as $reason => $items) {
                $this->line("  Reason: {$reason}");

                foreach ($items as $item) {
                    $this->line(
                        '    '.json_encode(
                            $item,
                            JSON_UNESCAPED_SLASHES
                            | JSON_UNESCAPED_UNICODE
                        )
                    );
                }
            }
        }
    }

    /**
     * Display final synchronization summary.
     */
    private function printSummary(array $stats, bool $dryRun): void
    {
        $this->newLine();

        $this->info('Blender Open Data synchronization finished.');

        $this->table(
            ['Metric', 'Count'],
            [
                ['Fetched benchmark samples', number_format($stats['fetched'])],
                ['Matched samples', number_format($stats['matched'])],
                ['CPU samples', number_format($stats['cpu'])],
                ['GPU samples', number_format($stats['gpu'])],
                ['Unmatched samples', number_format($stats['unmatched'])],
                ['Failed samples', number_format($stats['failed'])],
                ['Created rows', number_format($stats['created'])],
                ['Updated rows', number_format($stats['updated'])],
            ]
        );

        $this->printDiagnosticTable(
            'UNMATCHED BREAKDOWN',
            $stats['unmatched_reasons']
        );

        $this->printDiagnosticTable(
            'FAILED BREAKDOWN',
            $stats['failed_reasons']
        );

        // New frequency diagnostics.
        $this->printDeviceFrequencies(
            $stats['device_frequencies']
        );

        $this->printDiagnosticExamples($stats['examples']);

        if ($dryRun) {
            $this->newLine();

            $this->warn(
                'DRY RUN: No benchmark results were written to the database.'
            );
        }
    }
}
