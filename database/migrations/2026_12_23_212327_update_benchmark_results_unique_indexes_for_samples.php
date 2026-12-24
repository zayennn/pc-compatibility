<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        /*
        |--------------------------------------------------------------------------
        | CPU Benchmark Results
        |--------------------------------------------------------------------------
        */

        Schema::table('cpu_benchmark_results', function (Blueprint $table) {
            // Buat index khusus agar Foreign Key tetap memiliki index pendukung.
            $table->index(
                'cpu_id',
                'cpu_benchmark_results_cpu_id_index'
            );
        });

        Schema::table('cpu_benchmark_results', function (Blueprint $table) {
            // Hapus unique index lama.
            $table->dropUnique('cpu_benchmark_result_unique');

            // Buat unique index baru dengan external_id.
            $table->unique(
                [
                    'cpu_id',
                    'benchmark_source_id',
                    'benchmark_key',
                    'benchmark_version',
                    'metric_key',
                    'test_name',
                    'external_id',
                ],
                'cpu_benchmark_result_sample_unique'
            );
        });

        /*
        |--------------------------------------------------------------------------
        | GPU Benchmark Results
        |--------------------------------------------------------------------------
        */

        Schema::table('gpu_benchmark_results', function (Blueprint $table) {
            // Buat index khusus agar Foreign Key tetap memiliki index pendukung.
            $table->index(
                'gpu_id',
                'gpu_benchmark_results_gpu_id_index'
            );
        });

        Schema::table('gpu_benchmark_results', function (Blueprint $table) {
            // Hapus unique index lama.
            $table->dropUnique('gpu_benchmark_result_unique');

            // Buat unique index baru dengan external_id.
            $table->unique(
                [
                    'gpu_id',
                    'benchmark_source_id',
                    'benchmark_key',
                    'benchmark_version',
                    'metric_key',
                    'test_name',
                    'external_id',
                ],
                'gpu_benchmark_result_sample_unique'
            );
        });
    }

    public function down(): void
    {
        /*
        |--------------------------------------------------------------------------
        | Rollback CPU Benchmark Results
        |--------------------------------------------------------------------------
        */

        Schema::table('cpu_benchmark_results', function (Blueprint $table) {
            $table->dropUnique('cpu_benchmark_result_sample_unique');

            $table->unique(
                [
                    'cpu_id',
                    'benchmark_source_id',
                    'benchmark_key',
                    'benchmark_version',
                    'metric_key',
                    'test_name',
                ],
                'cpu_benchmark_result_unique'
            );
        });

        /*
        |--------------------------------------------------------------------------
        | Rollback GPU Benchmark Results
        |--------------------------------------------------------------------------
        */

        Schema::table('gpu_benchmark_results', function (Blueprint $table) {
            $table->dropUnique('gpu_benchmark_result_sample_unique');

            $table->unique(
                [
                    'gpu_id',
                    'benchmark_source_id',
                    'benchmark_key',
                    'benchmark_version',
                    'metric_key',
                    'test_name',
                ],
                'gpu_benchmark_result_unique'
            );
        });

        // Index biasa sengaja dipertahankan.
        // Index ini tetap valid untuk mendukung Foreign Key.
    }
};