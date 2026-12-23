<?php

namespace App\Console\Commands;

use App\Models\HardwareSource;
use App\Services\Hardware\HardwareSyncService;
use Illuminate\Console\Command;
use Throwable;

class SyncHardwareCatalog extends Command
{
    protected $signature = 'hardware:sync
        {--resource=all : all, cpus, or gpus}
        {--all : Synchronize every available hardware record from all enabled providers}';

    protected $description = 'Synchronize the complete CPU and GPU hardware catalogs';

    public function handle(HardwareSyncService $service): int
    {
        $resource = $this->option('all')
            ? 'all'
            : $this->option('resource');

        if (!in_array($resource, ['all', 'cpus', 'gpus'], true)) {
            $this->error('Invalid resource. Use all, cpus, or gpus.');

            return self::FAILURE;
        }

        $this->newLine();
        $this->info('RigMatch Full Hardware Synchronization');
        $this->line('Resource: ' . strtoupper($resource));
        $this->line('Mode: Import all available records');
        $this->newLine();

        $overallFailed = false;

        try {
            $service->registerSources();

            // ==========================================
            // CPU SYNCHRONIZATION
            // ==========================================

            if (in_array($resource, ['all', 'cpus'], true)) {
                $this->newLine();
                $this->info('Synchronizing complete CPU catalog...');

                $result = $this->runTechApiSync(
                    $service,
                    'cpus'
                );

                $this->displayResult($result);

                if ($result['failed'] > 0) {
                    $overallFailed = true;
                }
            }

            // ==========================================
            // GPU SYNCHRONIZATION
            // ==========================================

            if (in_array($resource, ['all', 'gpus'], true)) {
                $this->newLine();
                $this->info('Synchronizing complete TechAPI GPU catalog...');

                $result = $this->runTechApiSync(
                    $service,
                    'gpus'
                );

                $this->displayResult($result);

                if ($result['failed'] > 0) {
                    $overallFailed = true;
                }

                // ======================================
                // OPEN GPU DB
                // ======================================

                $this->newLine();
                $this->info('Synchronizing complete Open GPU DB catalog...');

                $result = $service->syncOpenGpuDb();

                $this->displayResult($result);

                if ($result['failed'] > 0) {
                    $overallFailed = true;
                }
            }

            $this->newLine();

            if ($overallFailed) {
                $this->warn(
                    'Synchronization finished with some failed records.'
                );

                $this->line(
                    'Check the hardware_sync_logs table for details.'
                );

                return self::FAILURE;
            }

            $this->info(
                'Full hardware synchronization completed successfully.'
            );

            return self::SUCCESS;

        } catch (Throwable $exception) {
            report($exception);

            $this->newLine();

            $this->error(
                'Hardware synchronization failed: '
                . $exception->getMessage()
            );

            return self::FAILURE;
        }
    }

    /**
     * Run a complete TechAPI synchronization with progress output.
     */
    protected function runTechApiSync(
        HardwareSyncService $service,
        string $resource
    ): array {
        $progressBar = null;

        $result = $service->syncTechApiResource(
            $resource,
            function (int $processed, int $total) use (&$progressBar) {
                if ($progressBar === null) {
                    $progressBar = $this->output->createProgressBar($total);

                    $progressBar->setFormat(
                        ' %current%/%max% [%bar%] %percent:3s%% | %elapsed:6s%'
                    );

                    $progressBar->start();
                }

                if ($processed > 0) {
                    $progressBar->setProgress($processed);
                }
            }
        );

        if ($progressBar !== null) {
            $progressBar->finish();
            $this->newLine(2);
        }

        return $result;
    }

    /**
     * Display synchronization statistics.
     */
    protected function displayResult(array $result): void
    {
        $this->table(
            ['Metric', 'Value'],
            [
                ['Source', $result['source']],
                ['Resource', $result['resource'] ?? 'GPU'],
                ['Total Available', $result['total_available'] ?? $result['processed']],
                ['Processed', $result['processed']],
                ['Created', $result['created']],
                ['Updated', $result['updated']],
                ['Failed', $result['failed']],
                ['Status', $result['status']],
            ]
        );

        if (!empty($result['errors'])) {
            $this->warn('Some records could not be synchronized:');

            foreach (array_slice($result['errors'], 0, 10) as $error) {
                $this->line(
                    '- ' . ($error['slug'] ?? 'unknown')
                    . ': '
                    . ($error['message'] ?? 'Unknown error')
                );
            }

            if (count($result['errors']) > 10) {
                $this->line('Additional errors are available in the sync log.');
            }
        }
    }
}