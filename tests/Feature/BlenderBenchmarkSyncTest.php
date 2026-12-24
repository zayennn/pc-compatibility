<?php

namespace Tests\Feature;

use App\Models\BenchmarkSyncLog;
use App\Models\Cpu;
use App\Models\CpuBenchmarkResult;
use App\Models\Gpu;
use App\Models\GpuBenchmarkResult;
use App\Services\Benchmarks\BenchmarkMatchingService;
use App\Services\Benchmarks\BlenderOpenDataProvider;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use ZipArchive;

class BlenderBenchmarkSyncTest extends TestCase
{
    use RefreshDatabase;

    public function test_matching_normalizes_known_cpu_gpu_variants_without_merging_models(): void
    {
        $cpu = Cpu::create([
            'name' => 'Intel Core i7-4790K (Devil\'s Canyon)',
            'slug' => 'intel-core-i7-4790k-devils-canyon',
        ]);
        $appleCpu = Cpu::create([
            'name' => 'Apple M1 Max',
            'slug' => 'apple-m1-max-cpu',
        ]);
        $amdCpu = Cpu::create([
            'name' => 'AMD Ryzen 5 3400G',
            'slug' => 'amd-ryzen-5-3400g',
        ]);
        $tigerLakeCpu = Cpu::create([
            'name' => 'Intel Core i7-1185G7 (Tiger Lake-UP3)',
            'slug' => 'intel-core-i7-1185g7',
        ]);
        $xeonCpu = Cpu::create([
            'name' => 'Intel Xeon E5-2670',
            'slug' => 'intel-xeon-e5-2670',
        ]);
        $quadCoreCpu = Cpu::create([
            'name' => 'AMD Ryzen 5 1500X',
            'slug' => 'amd-ryzen-5-1500x',
        ]);
        $opteronCpu = Cpu::create([
            'name' => 'AMD Opteron 6234',
            'slug' => 'amd-opteron-6234',
        ]);
        $phenomCpu = Cpu::create([
            'name' => 'AMD Phenom II X6 1090T Black Edition (Thuban)',
            'slug' => 'amd-phenom-ii-x6-1090t-black-edition',
        ]);
        $opteronAbuDhabi = Cpu::create([
            'name' => 'AMD Opteron 6386 SE (Abu Dhabi)',
            'slug' => 'amd-opteron-6386-se-abu-dhabi',
        ]);
        Cpu::create([
            'name' => 'AMD A10-7850K',
            'slug' => 'amd-a10-7850k',
        ]);
        Cpu::create([
            'name' => 'AMD A10-7850K APU',
            'slug' => 'amd-a10-7850k-apu',
        ]);

        $maxQ = Gpu::create([
            'name' => 'GeForce RTX 2070 Max-Q',
            'slug' => 'geforce-rtx-2070-max-q',
        ]);

        $mobile = Gpu::create([
            'name' => 'GeForce RTX 3070 Mobile',
            'slug' => 'geforce-rtx-3070-mobile',
        ]);

        $desktop = Gpu::create([
            'name' => 'GeForce RTX 2070',
            'slug' => 'geforce-rtx-2070',
        ]);

        $rtxA4000 = Gpu::create([
            'name' => 'RTX A4000',
            'slug' => 'rtx-a4000',
        ]);

        $appleGpu = Gpu::create([
            'name' => 'Apple M1 Max',
            'slug' => 'apple-m1-max',
        ]);

        $radeonXt = Gpu::create([
            'name' => 'Radeon RX 6800 XT',
            'slug' => 'radeon-rx-6800-xt',
        ]);

        $radeonOem = Gpu::create([
            'name' => 'Radeon RX 5500 OEM',
            'slug' => 'radeon-rx-5500-oem',
        ]);

        $a100 = Gpu::create([
            'name' => 'A100 SXM4 40 GB',
            'slug' => 'a100-sxm4-40-gb',
        ]);

        $radeonVII = Gpu::create([
            'name' => 'Radeon VII',
            'slug' => 'radeon-vii',
        ]);

        $matching = new BenchmarkMatchingService;

        $this->assertSame(
            ['status' => 'matched', 'id' => $cpu->id],
            $matching->matchCpu('Intel Core i7-4790K CPU @ 4.00GHz')
        );
        $this->assertSame(
            ['status' => 'matched', 'id' => $appleCpu->id],
            $matching->matchCpu('Apple M1 Max @ 2.50GHz')
        );
        $this->assertSame(
            ['status' => 'matched', 'id' => $amdCpu->id],
            $matching->matchCpu(
                'AMD Ryzen 5 3400G with Radeon Vega Graphics'
            )
        );
        $this->assertSame(
            ['status' => 'matched', 'id' => $tigerLakeCpu->id],
            $matching->matchCpu(
                '11th Gen Intel Core i7-1185G7 @ 3.00GHz'
            )
        );
        $this->assertSame(
            ['status' => 'matched', 'id' => $xeonCpu->id],
            $matching->matchCpu(
                'Intel Xeon CPU E5-2670 0 @ 2.60GHz'
            )
        );
        $this->assertSame(
            ['status' => 'matched', 'id' => $quadCoreCpu->id],
            $matching->matchCpu(
                'AMD Ryzen 5 1500X Quad-Core Processor'
            )
        );
        $this->assertSame(
            ['status' => 'matched', 'id' => $opteronCpu->id],
            $matching->matchCpu('AMD Opteron Processor 6234')
        );
        $this->assertSame(
            ['status' => 'matched', 'id' => $phenomCpu->id],
            $matching->matchCpu('AMD Phenom(tm) II X6 1090T Processor')
        );
        $this->assertSame(
            ['status' => 'matched', 'id' => $opteronAbuDhabi->id],
            $matching->matchCpu('AMD Opteron(tm) Processor 6386 SE')
        );
        $this->assertSame(
            'ambiguous',
            $matching->matchCpu(
                'AMD A10-7850K APU Radeon R7, 12 Compute Cores 4C+8G'
            )['status']
        );
        $this->assertSame(
            ['status' => 'matched', 'id' => $maxQ->id],
            $matching->matchGpu(
                'OPTIX NVIDIA GeForce RTX 2070 with Max-Q Design'
            )
        );
        $this->assertSame(
            ['status' => 'matched', 'id' => $desktop->id],
            $matching->matchGpu('CUDA GeForce RTX 2070')
        );
        $this->assertSame(
            ['status' => 'matched', 'id' => $mobile->id],
            $matching->matchGpu(
                'OPTIX NVIDIA GeForce RTX 3070 Laptop GPU'
            )
        );
        $this->assertSame(
            ['status' => 'matched', 'id' => $rtxA4000->id],
            $matching->matchGpu('CUDA NVIDIA RTX A4000')
        );
        $this->assertSame(
            ['status' => 'matched', 'id' => $appleGpu->id],
            $matching->matchGpu('METAL Apple M1 Max (GPU)')
        );
        $this->assertSame(
            ['status' => 'matched', 'id' => $radeonXt->id],
            $matching->matchGpu('HIP AMD Radeon RX 6800 XT')
        );
        $this->assertSame(
            ['status' => 'matched', 'id' => $radeonOem->id],
            $matching->matchGpu('OPENCL AMD Radeon RX 5500 OEM')
        );
        $this->assertSame(
            ['status' => 'matched', 'id' => $maxQ->id],
            $matching->matchGpu(
                'CUDA GeForce RTX 2070 with Max-Q Design (Display)'
            )
        );
        $this->assertSame(
            ['status' => 'matched', 'id' => $a100->id],
            $matching->matchGpu('OPTIX NVIDIA A100-SXM4-40GB')
        );
        $this->assertSame(
            ['status' => 'matched', 'id' => $radeonVII->id],
            $matching->matchGpu('OPENCL Vega 20 [Radeon VII]')
        );
        $this->assertSame(
            'unmatched',
            $matching->matchGpu('CUDA NVIDIA GeForce RTX 2070 Ti')['status']
        );
        $this->assertSame(
            'unmatched',
            $matching->matchGpu(
                'OPENCL Navi 21 [Radeon RX 6800/6800 XT / 6900 XT]'
            )['status']
        );
    }

    public function test_duplicate_gpu_aliases_are_reported_as_ambiguous(): void
    {
        Gpu::create([
            'name' => 'Radeon RX 6800',
            'slug' => 'radeon-rx-6800',
            'aliases' => ['Shared adapter name'],
        ]);

        Gpu::create([
            'name' => 'Radeon RX 6800 XT',
            'slug' => 'radeon-rx-6800-xt',
            'aliases' => ['Shared adapter name'],
        ]);

        $matching = new BenchmarkMatchingService;

        $this->assertSame(
            ['status' => 'ambiguous', 'id' => null],
            $matching->matchGpu('Shared adapter name')
        );
    }

    public function test_duplicate_memory_format_names_are_not_arbitrarily_selected(): void
    {
        Gpu::create([
            'name' => 'GeForce GTX 1060 6 GB',
            'slug' => 'geforce-gtx-1060-6-gb',
        ]);

        Gpu::create([
            'name' => 'GeForce GTX 1060 6GB',
            'slug' => 'geforce-gtx-1060-6gb',
        ]);

        $matching = new BenchmarkMatchingService;

        $this->assertSame(
            ['status' => 'ambiguous', 'id' => null],
            $matching->matchGpu('GeForce GTX 1060 6GB')
        );
    }

    public function test_provider_reads_jsonl_records_and_preserves_line_numbers(): void
    {
        $archive = $this->createArchive([
            json_encode(['id' => 'modern', 'data' => [['stats' => []]]]),
            '',
            json_encode([
                'id' => 'legacy',
                'data' => [
                    'blender_version' => ['version' => '3.6'],
                    'device_info' => [],
                    'scenes' => [],
                ],
            ]),
        ]);

        try {
            $records = iterator_to_array(
                app(BlenderOpenDataProvider::class)->records($archive)
            );

            $this->assertCount(2, $records);
            $this->assertSame([1, 3], array_column($records, 'line'));
            $this->assertSame('legacy', $records[1]['record']['id']);
        } finally {
            unlink($archive);
        }
    }

    public function test_crashed_legacy_scene_is_reported_as_a_benchmark_failure(): void
    {
        $archive = $this->createArchive([
            json_encode([
                'id' => 'crashed-scene',
                'data' => [
                    'blender_version' => ['version' => '2.79'],
                    'device_info' => [
                        'device_type' => 'CPU',
                        'compute_devices' => ['Intel Core i7-4790K'],
                    ],
                    'scenes' => [[
                        'name' => 'classroom',
                        'stats' => ['result' => 'CRASH'],
                    ]],
                ],
            ]),
        ]);

        try {
            $this->artisan('benchmark:sync-blender', [
                'archive' => $archive,
                '--dry-run' => true,
            ])
                ->expectsOutputToContain('benchmark_crashed')
                ->expectsOutputToContain('"benchmark_result":"CRASH"')
                ->assertSuccessful();

            $this->assertDatabaseCount('benchmark_sources', 0);
        } finally {
            unlink($archive);
        }
    }

    public function test_sync_dry_run_is_read_only_and_import_is_idempotent_with_metadata(): void
    {
        $cpu = Cpu::create([
            'name' => 'Intel Core i7-4790K (Devil\'s Canyon)',
            'slug' => 'intel-core-i7-4790k-devils-canyon',
        ]);

        $gpu = Gpu::create([
            'name' => 'GeForce RTX 2070 Max-Q',
            'slug' => 'geforce-rtx-2070-max-q',
        ]);

        $archive = $this->createArchive([
            json_encode([
                'id' => 'modern-cpu',
                'timestamp' => '2025-04-12T10:00:00Z',
                'data' => [[
                    'blender_version' => ['version' => '4.2.0'],
                    'device_info' => [
                        'device_type' => 'CPU',
                        'compute_devices' => [[
                            'type' => 'CPU',
                            'name' => 'Intel Core i7-4790K CPU @ 4.00GHz',
                        ]],
                    ],
                    'stats' => ['render_time_no_sync' => 12.5],
                    'scene' => ['name' => 'Classroom'],
                ]],
            ]),
            json_encode([
                'id' => 'legacy-gpu',
                'data' => [
                    'blender_version' => ['version' => '3.6.0'],
                    'device_info' => [
                        'device_type' => 'OPTIX',
                        'compute_devices' => [
                            'OPTIX NVIDIA GeForce RTX 2070 with Max-Q Design',
                        ],
                    ],
                    'timestamp' => '2020-01-02T03:04:05Z',
                    'scenes' => [
                        [
                            'name' => 'BMW27',
                            'stats' => ['render_time_no_sync' => 44.2],
                        ],
                        [
                            'name' => 'Classroom',
                            'stats' => ['render_time_no_sync' => 33.5],
                        ],
                    ],
                ],
            ]),
        ]);

        try {
            $this->artisan('benchmark:sync-blender', [
                'archive' => $archive,
                '--dry-run' => true,
            ])->assertSuccessful();

            $this->assertDatabaseCount('benchmark_sources', 0);
            $this->assertDatabaseCount('cpu_benchmark_results', 0);
            $this->assertDatabaseCount('gpu_benchmark_results', 0);

            $this->artisan('benchmark:sync-blender', [
                'archive' => $archive,
            ])->assertSuccessful();

            $this->artisan('benchmark:sync-blender', [
                'archive' => $archive,
            ])->assertSuccessful();

            $this->assertDatabaseCount('cpu_benchmark_results', 1);
            $this->assertDatabaseCount('gpu_benchmark_results', 2);

            $syncLogs = BenchmarkSyncLog::orderBy('id')->get();
            $this->assertCount(2, $syncLogs);
            $this->assertSame(3, $syncLogs[0]->created_count);
            $this->assertSame(0, $syncLogs[0]->updated_count);
            $this->assertSame(0, $syncLogs[1]->created_count);
            $this->assertSame(3, $syncLogs[1]->updated_count);

            $cpuResult = CpuBenchmarkResult::firstOrFail();
            $this->assertSame($cpu->id, $cpuResult->cpu_id);
            $this->assertSame('blender', $cpuResult->benchmark_key);
            $this->assertSame('4.2.0', $cpuResult->benchmark_version);
            $this->assertSame('render_time_no_sync', $cpuResult->metric_key);
            $this->assertSame('scene:Classroom | backend:CPU', $cpuResult->test_name);
            $this->assertSame('blender:modern-cpu:0', $cpuResult->external_id);
            $this->assertSame('seconds', $cpuResult->unit);
            $this->assertNotNull($cpuResult->collected_at);
            $this->assertSame('blender-open-data', $cpuResult->source->slug);
            $this->assertSame(
                '2025-04-12 10:00:00',
                $cpuResult->tested_at->utc()->format('Y-m-d H:i:s')
            );

            $gpuResults = GpuBenchmarkResult::orderBy('score')->get();
            $this->assertTrue($gpuResults->every(
                fn (GpuBenchmarkResult $result): bool => $result->gpu_id === $gpu->id
            ));
            $this->assertSame('OPTIX', $gpuResults->first()->raw_data['backend']);
            $this->assertSame(
                ['Classroom', 'BMW27'],
                $gpuResults->pluck('raw_data.scene')->all()
            );
            $this->assertSame('3.6.0', $gpuResults->first()->benchmark_version);
        } finally {
            unlink($archive);
        }
    }

    private function createArchive(array $records): string
    {
        $path = tempnam(sys_get_temp_dir(), 'blender-benchmark-');
        $archive = new ZipArchive;

        $this->assertNotFalse($path);
        $this->assertTrue($archive->open($path, ZipArchive::OVERWRITE) === true);
        $this->assertTrue($archive->addFromString(
            'records.jsonl',
            implode("\n", $records)."\n"
        ));
        $archive->close();

        return $path;
    }
}
