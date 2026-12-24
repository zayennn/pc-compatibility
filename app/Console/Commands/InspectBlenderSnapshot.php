<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use ZipArchive;
use Throwable;

class InspectBlenderSnapshot extends Command
{
    protected $signature = 'benchmark:inspect-blender
        {archive : Path to Blender Open Data ZIP archive}';

    protected $description = 'Inspect Blender Open Data snapshot structure';

    public function handle(): int
    {
        $archivePath = $this->argument('archive');

        if (! str_starts_with($archivePath, DIRECTORY_SEPARATOR)
            && ! preg_match('/^[A-Za-z]:[\/\\\\]/', $archivePath)) {
            $archivePath = base_path($archivePath);
        }

        if (! file_exists($archivePath)) {
            $this->error("Archive not found: {$archivePath}");

            return self::FAILURE;
        }

        $zip = new ZipArchive();

        $result = $zip->open($archivePath);

        if ($result !== true) {
            $this->error('Unable to open ZIP archive.');

            return self::FAILURE;
        }

        $this->info('ZIP archive opened successfully.');
        $this->newLine();

        $this->info('Archive contents:');

        $dataFiles = [];

        for ($i = 0; $i < $zip->numFiles; $i++) {
            $name = $zip->getNameIndex($i);

            $this->line("- {$name}");

            if (
                str_ends_with(strtolower($name), '.jsonl') ||
                str_ends_with(strtolower($name), '.json')
            ) {
                $dataFiles[] = $name;
            }

            if (str_contains(strtolower($name), 'license')) {
                $this->line('  [License file detected]');
            }
        }

        if (empty($dataFiles)) {
            $this->warn('No JSON or JSONL files found.');

            $zip->close();

            return self::FAILURE;
        }

        $this->newLine();
        $this->info('Inspecting benchmark records...');

        foreach ($dataFiles as $fileName) {
            $this->newLine();
            $this->info("File: {$fileName}");

            $stream = $zip->getStream($fileName);

            if ($stream === false) {
                $this->warn("Cannot read {$fileName}");

                continue;
            }

            $recordCount = 0;

            while (! feof($stream) && $recordCount < 3) {
                $line = fgets($stream);

                if ($line === false || trim($line) === '') {
                    continue;
                }

                try {
                    $record = json_decode(
                        $line,
                        true,
                        512,
                        JSON_THROW_ON_ERROR
                    );

                    $this->line(
                        json_encode(
                            $record,
                            JSON_PRETTY_PRINT |
                            JSON_UNESCAPED_SLASHES
                        )
                    );

                    $recordCount++;
                } catch (Throwable $exception) {
                    $this->warn(
                        'Unable to decode line: ' .
                        $exception->getMessage()
                    );

                    break;
                }
            }

            fclose($stream);

            $this->info("Records inspected: {$recordCount}");
        }

        $zip->close();

        return self::SUCCESS;
    }
}