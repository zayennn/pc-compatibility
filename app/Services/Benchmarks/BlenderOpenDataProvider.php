<?php

namespace App\Services\Benchmarks;

use Generator;
use RuntimeException;
use ZipArchive;
use JsonException;

class BlenderOpenDataProvider
{
    /**
     * Read Blender Open Data JSONL records from a ZIP archive.
     *
     * Each yielded item contains:
     * - line: JSONL line number
     * - record: decoded JSON record
     */
    public function records(string $archivePath): Generator
    {
        if (! is_file($archivePath)) {
            throw new RuntimeException(
                "Benchmark archive not found: {$archivePath}"
            );
        }

        $zip = new ZipArchive();

        $opened = $zip->open($archivePath);

        if ($opened !== true) {
            throw new RuntimeException(
                "Unable to open ZIP archive. Error code: {$opened}"
            );
        }

        $jsonlEntry = $this->findJsonlEntry($zip);

        if ($jsonlEntry === null) {
            $zip->close();

            throw new RuntimeException(
                'No JSONL file was found inside the ZIP archive.'
            );
        }

        $stream = $zip->getStream($jsonlEntry);

        if ($stream === false) {
            $zip->close();

            throw new RuntimeException(
                "Unable to read archive entry: {$jsonlEntry}"
            );
        }

        $lineNumber = 0;

        try {
            while (($line = fgets($stream)) !== false) {
                $lineNumber++;

                $line = trim($line);

                if ($line === '') {
                    continue;
                }

                try {
                    $record = json_decode(
                        $line,
                        true,
                        512,
                        JSON_THROW_ON_ERROR
                    );
                } catch (JsonException $exception) {
                    throw new RuntimeException(
                        "Invalid JSON at JSONL line {$lineNumber}: "
                        . $exception->getMessage(),
                        previous: $exception
                    );
                }

                if (! is_array($record)) {
                    throw new RuntimeException(
                        "Invalid record structure at line {$lineNumber}."
                    );
                }

                yield [
                    'line' => $lineNumber,
                    'record' => $record,
                ];
            }
        } finally {
            fclose($stream);
            $zip->close();
        }
    }

    /**
     * Find the JSONL file inside the archive.
     */
    private function findJsonlEntry(ZipArchive $zip): ?string
    {
        for ($i = 0; $i < $zip->numFiles; $i++) {
            $name = $zip->getNameIndex($i);

            if (
                is_string($name)
                && str_ends_with(strtolower($name), '.jsonl')
            ) {
                return $name;
            }
        }

        return null;
    }
}