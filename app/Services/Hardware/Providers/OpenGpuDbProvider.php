<?php

namespace App\Services\Hardware\Providers;

use Illuminate\Support\Facades\Http;
use RuntimeException;

class OpenGpuDbProvider
{
    public function getCatalog(): array
    {
        $response = Http::acceptJson()
            ->timeout(config('hardware.open_gpu_db.timeout', 60))
            ->get(config('hardware.open_gpu_db.runtime_url'));

        $response->throw();

        $data = $response->json();

        if (!isset($data['gpus']) || !is_array($data['gpus'])) {
            throw new RuntimeException(
                'Invalid Open GPU DB response.'
            );
        }

        return $data;
    }
}