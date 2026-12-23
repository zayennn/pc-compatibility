<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Cpu;
use App\Models\Gpu;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class HardwareController extends Controller
{
    /**
     * Search CPU and GPU simultaneously.
     *
     * GET /api/hardware/search
     */
    public function search(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'type' => ['nullable', Rule::in(['all', 'cpu', 'gpu'])],
            'manufacturer' => ['nullable', 'string', 'max:100'],
            'category' => [
                'nullable',
                Rule::in(['desktop', 'laptop', 'integrated', 'workstation']),
            ],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:50'],
        ]);

        $keyword = trim($validated['q'] ?? '');
        $type = $validated['type'] ?? 'all';
        $manufacturer = $validated['manufacturer'] ?? null;
        $category = $validated['category'] ?? null;
        $perPage = (int) ($validated['per_page'] ?? 10);

        $cpus = collect();
        $gpus = collect();

        $cpuTotal = 0;
        $gpuTotal = 0;

        if (in_array($type, ['all', 'cpu'], true)) {
            $cpuQuery = Cpu::query();

            $this->applySearchFilters(
                $cpuQuery,
                $keyword,
                $manufacturer
            );

            $cpuTotal = (clone $cpuQuery)->count();

            $cpus = $cpuQuery
                ->orderBy('name')
                ->limit($perPage)
                ->get([
                    'id',
                    'name',
                    'slug',
                    'manufacturer',
                    'segment',
                    'architecture',
                    'cores',
                    'threads',
                    'base_clock_mhz',
                    'boost_clock_mhz',
                    'tdp_w',
                ]);
        }

        if (in_array($type, ['all', 'gpu'], true)) {
            $gpuQuery = Gpu::query();

            $this->applySearchFilters(
                $gpuQuery,
                $keyword,
                $manufacturer
            );

            if ($category) {
                $gpuQuery->where('category', $category);
            }

            $gpuTotal = (clone $gpuQuery)->count();

            $gpus = $gpuQuery
                ->orderBy('name')
                ->limit($perPage)
                ->get([
                    'id',
                    'name',
                    'slug',
                    'manufacturer',
                    'category',
                    'architecture',
                    'vram_gb',
                    'memory_type',
                    'memory_bandwidth_gbps',
                    'tdp_w',
                    'is_integrated',
                    'is_verified',
                ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Hardware search completed.',
            'filters' => [
                'keyword' => $keyword,
                'type' => $type,
                'manufacturer' => $manufacturer,
                'category' => $category,
                'per_page' => $perPage,
            ],
            'data' => [
                'cpus' => $cpus,
                'gpus' => $gpus,
            ],
            'meta' => [
                'cpu_total' => $cpuTotal,
                'gpu_total' => $gpuTotal,
                'total' => $cpuTotal + $gpuTotal,
            ],
        ]);
    }

    /**
     * List CPUs with pagination.
     *
     * GET /api/hardware/cpus
     */
    public function cpus(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'manufacturer' => ['nullable', 'string', 'max:100'],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:100'],
        ]);

        $query = Cpu::query();

        $this->applySearchFilters(
            $query,
            trim($validated['q'] ?? ''),
            $validated['manufacturer'] ?? null
        );

        $hardware = $query
            ->orderBy('name')
            ->paginate((int) ($validated['per_page'] ?? 20))
            ->withQueryString();

        return response()->json([
            'success' => true,
            'data' => $hardware->items(),
            'meta' => [
                'current_page' => $hardware->currentPage(),
                'last_page' => $hardware->lastPage(),
                'per_page' => $hardware->perPage(),
                'total' => $hardware->total(),
            ],
        ]);
    }

    /**
     * List GPUs with pagination and category filter.
     *
     * GET /api/hardware/gpus
     */
    public function gpus(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'manufacturer' => ['nullable', 'string', 'max:100'],
            'category' => [
                'nullable',
                Rule::in(['desktop', 'laptop', 'integrated', 'workstation']),
            ],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:100'],
        ]);

        $query = Gpu::query();

        $this->applySearchFilters(
            $query,
            trim($validated['q'] ?? ''),
            $validated['manufacturer'] ?? null
        );

        if (!empty($validated['category'])) {
            $query->where('category', $validated['category']);
        }

        $hardware = $query
            ->orderBy('name')
            ->paginate((int) ($validated['per_page'] ?? 20))
            ->withQueryString();

        return response()->json([
            'success' => true,
            'data' => $hardware->items(),
            'meta' => [
                'current_page' => $hardware->currentPage(),
                'last_page' => $hardware->lastPage(),
                'per_page' => $hardware->perPage(),
                'total' => $hardware->total(),
            ],
        ]);
    }

    /**
     * Show CPU details.
     *
     * GET /api/hardware/cpus/{slug}
     */
    public function showCpu(string $slug): JsonResponse
    {
        $cpu = Cpu::query()
            ->where('slug', $slug)
            ->first();

        if (!$cpu) {
            return $this->notFound('CPU');
        }

        return response()->json([
            'success' => true,
            'data' => $cpu,
        ]);
    }

    /**
     * Show GPU details.
     *
     * GET /api/hardware/gpus/{slug}
     */
    public function showGpu(string $slug): JsonResponse
    {
        $gpu = Gpu::query()
            ->where('slug', $slug)
            ->first();

        if (!$gpu) {
            return $this->notFound('GPU');
        }

        return response()->json([
            'success' => true,
            'data' => $gpu,
        ]);
    }

    /**
     * Get available manufacturers and GPU categories.
     *
     * GET /api/hardware/filters
     */
    public function filters(): JsonResponse
    {
        $cpuManufacturers = Cpu::query()
            ->whereNotNull('manufacturer')
            ->where('manufacturer', '!=', '')
            ->distinct()
            ->orderBy('manufacturer')
            ->pluck('manufacturer');

        $gpuManufacturers = Gpu::query()
            ->whereNotNull('manufacturer')
            ->where('manufacturer', '!=', '')
            ->distinct()
            ->orderBy('manufacturer')
            ->pluck('manufacturer');

        $manufacturers = $cpuManufacturers
            ->merge($gpuManufacturers)
            ->unique()
            ->sort()
            ->values();

        return response()->json([
            'success' => true,
            'data' => [
                'manufacturers' => $manufacturers,
                'gpu_categories' => [
                    [
                        'value' => 'desktop',
                        'label' => 'Desktop GPU',
                    ],
                    [
                        'value' => 'laptop',
                        'label' => 'Laptop GPU',
                    ],
                    [
                        'value' => 'integrated',
                        'label' => 'Integrated GPU',
                    ],
                    [
                        'value' => 'workstation',
                        'label' => 'Workstation GPU',
                    ],
                ],
            ],
        ]);
    }

    /**
     * Apply reusable keyword and manufacturer filters.
     */
    private function applySearchFilters(
        Builder $query,
        string $keyword,
        ?string $manufacturer
    ): void {
        if ($keyword !== '') {
            $query->where(function (Builder $builder) use ($keyword) {
                $builder
                    ->where('name', 'LIKE', "%{$keyword}%")
                    ->orWhere('manufacturer', 'LIKE', "%{$keyword}%");
            });
        }

        if ($manufacturer) {
            $query->where('manufacturer', $manufacturer);
        }
    }

    /**
     * Standard 404 response.
     */
    private function notFound(string $type): JsonResponse
    {
        return response()->json([
            'success' => false,
            'message' => "{$type} not found.",
        ], 404);
    }
}