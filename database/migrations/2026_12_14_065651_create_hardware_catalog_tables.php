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
        | Hardware Sources
        |--------------------------------------------------------------------------
        */

        Schema::create('hardware_sources', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('base_url')->nullable();
            $table->string('license')->nullable();
            $table->boolean('is_active')->default(true);
            $table->json('settings')->nullable();
            $table->timestamp('last_synced_at')->nullable();
            $table->timestamps();
        });

        /*
        |--------------------------------------------------------------------------
        | CPUs
        |--------------------------------------------------------------------------
        */

        Schema::create('cpus', function (Blueprint $table) {
            $table->id();

            $table->string('name');
            $table->string('slug')->unique();

            $table->string('manufacturer')->nullable();
            $table->string('segment')->nullable();
            $table->string('architecture')->nullable();
            $table->string('socket')->nullable();

            $table->unsignedSmallInteger('cores')->nullable();
            $table->unsignedSmallInteger('threads')->nullable();

            $table->decimal('base_clock_mhz', 10, 2)->nullable();
            $table->decimal('boost_clock_mhz', 10, 2)->nullable();

            $table->unsignedSmallInteger('tdp_w')->nullable();

            $table->date('release_date')->nullable();

            $table->json('specs')->nullable();

            $table->timestamps();

            $table->index('manufacturer');
            $table->index('segment');
        });

        /*
        |--------------------------------------------------------------------------
        | GPUs
        |--------------------------------------------------------------------------
        */

        Schema::create('gpus', function (Blueprint $table) {
            $table->id();

            $table->string('name');
            $table->string('slug')->unique();

            $table->string('manufacturer')->nullable();

            $table->enum('category', [
                'desktop',
                'laptop',
                'integrated',
                'workstation',
            ])->default('desktop');

            $table->string('architecture')->nullable();

            $table->decimal('vram_gb', 10, 2)->nullable();

            $table->string('memory_type')->nullable();

            $table->unsignedSmallInteger('memory_bus_bit')->nullable();

            $table->decimal('memory_bandwidth_gbps', 12, 2)->nullable();

            $table->decimal('base_clock_mhz', 10, 2)->nullable();
            $table->decimal('boost_clock_mhz', 10, 2)->nullable();

            $table->unsignedSmallInteger('tdp_w')->nullable();

            $table->decimal('fp32_tflops', 12, 2)->nullable();

            $table->boolean('is_integrated')->default(false);
            $table->boolean('unified_memory')->default(false);
            $table->boolean('is_verified')->default(false);

            $table->date('release_date')->nullable();

            $table->json('aliases')->nullable();
            $table->json('specs')->nullable();

            $table->timestamps();

            $table->index('manufacturer');
            $table->index('category');
            $table->index('architecture');
        });

        /*
        |--------------------------------------------------------------------------
        | Hardware Source Records
        |--------------------------------------------------------------------------
        */

        Schema::create('hardware_source_records', function (Blueprint $table) {
            $table->id();

            $table->foreignId('hardware_source_id')
                ->constrained('hardware_sources')
                ->cascadeOnDelete();

            $table->string('hardware_type', 20);

            $table->unsignedBigInteger('hardware_id');

            $table->string('external_id');

            $table->text('external_url')->nullable();

            $table->json('raw_data')->nullable();

            $table->timestamp('last_synced_at')->nullable();

            $table->timestamps();

            $table->unique(
                [
                    'hardware_source_id',
                    'hardware_type',
                    'external_id',
                ],
                'hardware_source_external_unique'
            );

            $table->index(['hardware_type', 'hardware_id']);
        });

        /*
        |--------------------------------------------------------------------------
        | Hardware Sync Logs
        |--------------------------------------------------------------------------
        */

        Schema::create('hardware_sync_logs', function (Blueprint $table) {
            $table->id();

            $table->foreignId('hardware_source_id')
                ->nullable()
                ->constrained('hardware_sources')
                ->nullOnDelete();

            $table->string('hardware_type', 30)->default('all');

            $table->string('status', 30)->default('pending');

            $table->unsignedInteger('fetched_count')->default(0);
            $table->unsignedInteger('created_count')->default(0);
            $table->unsignedInteger('updated_count')->default(0);
            $table->unsignedInteger('failed_count')->default(0);

            $table->text('error_message')->nullable();

            $table->timestamp('started_at')->nullable();
            $table->timestamp('finished_at')->nullable();

            $table->timestamps();

            $table->index('status');
            $table->index('hardware_type');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hardware_sync_logs');
        Schema::dropIfExists('hardware_source_records');
        Schema::dropIfExists('gpus');
        Schema::dropIfExists('cpus');
        Schema::dropIfExists('hardware_sources');
    }
};