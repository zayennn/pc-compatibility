<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('cpu_benchmark_results', function (Blueprint $table) {
            $table->dropUnique('cpu_benchmark_result_sample_unique');
            $table->unique(
                ['benchmark_source_id', 'external_id'],
                'cpu_benchmark_source_external_unique'
            );
        });

        Schema::table('gpu_benchmark_results', function (Blueprint $table) {
            $table->dropUnique('gpu_benchmark_result_sample_unique');
            $table->unique(
                ['benchmark_source_id', 'external_id'],
                'gpu_benchmark_source_external_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::table('cpu_benchmark_results', function (Blueprint $table) {
            $table->dropUnique('cpu_benchmark_source_external_unique');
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

        Schema::table('gpu_benchmark_results', function (Blueprint $table) {
            $table->dropUnique('gpu_benchmark_source_external_unique');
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
};
