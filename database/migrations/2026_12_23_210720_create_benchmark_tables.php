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
        | Benchmark Sources
        |--------------------------------------------------------------------------
        */

        Schema::create('benchmark_sources', function (Blueprint $table) {
            $table->id();

            $table->string('name');
            $table->string('slug', 100)->unique();

            $table->string('website')->nullable();
            $table->string('base_url')->nullable();

            $table->string('license')->nullable();
            $table->string('license_url')->nullable();

            $table->boolean('is_active')->default(true);

            $table->json('settings')->nullable();

            $table->timestamp('last_synced_at')->nullable();

            $table->timestamps();

            $table->index('is_active');
        });

        /*
        |--------------------------------------------------------------------------
        | CPU Benchmark Results
        |--------------------------------------------------------------------------
        */

        Schema::create('cpu_benchmark_results', function (Blueprint $table) {
            $table->id();

            $table->foreignId('cpu_id')
                ->constrained('cpus')
                ->cascadeOnDelete();

            $table->foreignId('benchmark_source_id')
                ->constrained('benchmark_sources')
                ->cascadeOnDelete();

            $table->string('benchmark_key', 100);
            $table->string('benchmark_name');

            $table->string('benchmark_version', 50)->default('');

            $table->string('metric_key', 100);
            $table->string('metric_name');

            $table->string('test_name', 150)->default('');

            $table->decimal('score', 18, 6);

            $table->string('unit', 50)->nullable();

            $table->unsignedInteger('sample_count')->nullable();

            $table->string('external_id')->nullable();

            $table->text('source_url')->nullable();

            $table->timestamp('tested_at')->nullable();
            $table->timestamp('collected_at')->nullable();

            $table->json('raw_data')->nullable();

            $table->timestamps();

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

            $table->index(['benchmark_key', 'metric_key']);
            $table->index('score');
            $table->index('collected_at');
        });

        /*
        |--------------------------------------------------------------------------
        | GPU Benchmark Results
        |--------------------------------------------------------------------------
        */

        Schema::create('gpu_benchmark_results', function (Blueprint $table) {
            $table->id();

            $table->foreignId('gpu_id')
                ->constrained('gpus')
                ->cascadeOnDelete();

            $table->foreignId('benchmark_source_id')
                ->constrained('benchmark_sources')
                ->cascadeOnDelete();

            $table->string('benchmark_key', 100);
            $table->string('benchmark_name');

            $table->string('benchmark_version', 50)->default('');

            $table->string('metric_key', 100);
            $table->string('metric_name');

            $table->string('test_name', 150)->default('');

            $table->decimal('score', 18, 6);

            $table->string('unit', 50)->nullable();

            $table->unsignedInteger('sample_count')->nullable();

            $table->string('external_id')->nullable();

            $table->text('source_url')->nullable();

            $table->timestamp('tested_at')->nullable();
            $table->timestamp('collected_at')->nullable();

            $table->json('raw_data')->nullable();

            $table->timestamps();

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

            $table->index(['benchmark_key', 'metric_key']);
            $table->index('score');
            $table->index('collected_at');
        });

        /*
        |--------------------------------------------------------------------------
        | Benchmark Sync Logs
        |--------------------------------------------------------------------------
        */

        Schema::create('benchmark_sync_logs', function (Blueprint $table) {
            $table->id();

            $table->foreignId('benchmark_source_id')
                ->nullable()
                ->constrained('benchmark_sources')
                ->nullOnDelete();

            $table->string('hardware_type', 20)->default('all');

            $table->string('status', 30)->default('pending');

            $table->unsignedInteger('fetched_count')->default(0);
            $table->unsignedInteger('matched_count')->default(0);
            $table->unsignedInteger('created_count')->default(0);
            $table->unsignedInteger('updated_count')->default(0);
            $table->unsignedInteger('unmatched_count')->default(0);
            $table->unsignedInteger('failed_count')->default(0);

            $table->text('error_message')->nullable();

            $table->timestamp('started_at')->nullable();
            $table->timestamp('finished_at')->nullable();

            $table->timestamps();

            $table->index('status');
            $table->index('hardware_type');
            $table->index('started_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('benchmark_sync_logs');
        Schema::dropIfExists('gpu_benchmark_results');
        Schema::dropIfExists('cpu_benchmark_results');
        Schema::dropIfExists('benchmark_sources');
    }
};