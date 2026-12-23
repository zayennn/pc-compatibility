<?php

namespace App\Services\Hardware\Providers;

use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class TechApiProvider
{
    protected function client(): PendingRequest
    {
        return Http::acceptJson()
            ->baseUrl(config('hardware.techapi.base_url'))
            ->timeout(config('hardware.techapi.timeout', 30))
            ->retry(
                config('hardware.techapi.retry_times', 2),
                config('hardware.techapi.retry_sleep', 500)
            );
    }

    /**
     * Retrieve the CPU or GPU index.
     */
    public function getIndex(string $resource): array
    {
        $this->validateResource($resource);

        $response = $this->client()
            ->get("/v1/{$resource}/index.json");

        $response->throw();

        $data = $response->json();

        if (!isset($data['results']) || !is_array($data['results'])) {
            throw new RuntimeException(
                "Invalid TechAPI {$resource} index response."
            );
        }

        return $data;
    }

    /**
     * Retrieve a single CPU or GPU detail.
     */
    public function getDetail(
        string $resource,
        string $slug
    ): array {
        $this->validateResource($resource);

        $response = $this->client()
            ->get("/v1/{$resource}/{$slug}/index.json");

        $response->throw();

        $data = $response->json();

        if (!is_array($data) || empty($data['name'])) {
            throw new RuntimeException(
                "Invalid TechAPI detail response: {$slug}"
            );
        }

        return $data;
    }

    protected function validateResource(string $resource): void
    {
        if (!in_array($resource, ['cpus', 'gpus'], true)) {
            throw new RuntimeException(
                "Unsupported TechAPI resource: {$resource}"
            );
        }
    }
}