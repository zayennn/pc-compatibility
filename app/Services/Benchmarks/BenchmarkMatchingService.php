<?php

namespace App\Services\Benchmarks;

use App\Models\Cpu;
use App\Models\Gpu;

class BenchmarkMatchingService
{
    private array $cpuIndex = [];

    private array $gpuIndex = [];

    private const CPU_ARCHITECTURES = [
        'broadwell e',
        'broadwell ep',
        'broadwell ex',
        'broadwell u',
        'cascade lake',
        'cascade lake x',
        'cooper lake',
        'devil\'s canyon',
        'haswell e',
        'haswell ep',
        'ice lake',
        'ice lake u',
        'ice lake sp',
        'ivy bridge ep',
        'kaby lake r',
        'kaby lake g',
        'kaby lake u',
        'coffee lake r',
        'comet lake u',
        'rocket lake s',
        'alder lake n',
        'raptor lake p',
        'raptor lake s',
        'meteor lake u',
        'arrow lake s',
        'tiger lake up3',
        'tiger lake u',
        'tiger lake h',
        'skylake sp',
        'bristol ridge',
        'bloomfield',
        'lynnfield',
        'thuban',
        'deneb',
        'abu dhabi',
        'agena',
        'sandy bridge',
        'ivy bridge',
        'haswell',
        'broadwell',
        'skylake',
        'skylake u',
        'skylake x',
        'kabylake',
        'kaby lake',
        'coffeelake',
        'coffee lake',
        'comet lake',
        'rocket lake',
        'alder lake',
        'raptor lake',
        'meteor lake',
        'arrow lake',
        'zen',
        'zen 2',
        'zen 3',
        'zen 4',
        'zen 5',
        'piledriver',
        'steamroller',
        'excavator',
        'bulldozer',
        'puma',
        'bobcat',
    ];

    /**
     * Blender compute backend prefixes.
     *
     * These describe the rendering backend, not the GPU model.
     */
    private const GPU_BACKENDS = [
        'cuda',
        'optix',
        'hip',
        'metal',
        'opencl',
        'vulkan',
        'oneapi',
        'level zero',
    ];

    private const GPU_ARCHITECTURES = [
        'geforce',
        'tesla',
        'quadro',
        'titan',
        'rtx',
        'gtx',
        'nvs',
    ];

    public function __construct()
    {
        $this->buildCpuIndex();
        $this->buildGpuIndex();
    }

    public function matchCpu(string $deviceName): array
    {
        $normalized = $this->normalizeCpu($deviceName);

        return $this->matchNormalized($normalized, $this->cpuIndex);
    }

    public function matchGpu(string $deviceName): array
    {
        $normalized = $this->normalizeGpu($deviceName);

        return $this->matchNormalized($normalized, $this->gpuIndex);
    }

    private function buildCpuIndex(): void
    {
        Cpu::query()
            ->select(['id', 'name'])
            ->chunk(500, function ($cpus) {
                foreach ($cpus as $cpu) {
                    $this->addToIndex(
                        $this->cpuIndex,
                        $this->normalizeCpu($cpu->name),
                        $cpu->id
                    );
                }
            });
    }

    private function buildGpuIndex(): void
    {
        Gpu::query()
            ->select(['id', 'name', 'aliases'])
            ->chunk(500, function ($gpus) {
                foreach ($gpus as $gpu) {
                    $this->addToIndex(
                        $this->gpuIndex,
                        $this->normalizeGpu($gpu->name),
                        $gpu->id
                    );

                    $aliases = $gpu->aliases;

                    if (! is_array($aliases)) {
                        continue;
                    }

                    foreach ($aliases as $alias) {
                        if (! is_string($alias) || trim($alias) === '') {
                            continue;
                        }

                        $this->addToIndex(
                            $this->gpuIndex,
                            $this->normalizeGpu($alias),
                            $gpu->id
                        );
                    }
                }
            });
    }

    private function addToIndex(
        array &$index,
        string $normalized,
        int $hardwareId
    ): void {
        if ($normalized === '') {
            return;
        }

        if (! array_key_exists($normalized, $index)) {
            $index[$normalized] = $hardwareId;

            return;
        }

        if ($index[$normalized] !== $hardwareId) {
            $index[$normalized] = null;
        }
    }

    private function matchNormalized(
        string $normalized,
        array $index
    ): array {
        if ($normalized === '') {
            return [
                'status' => 'unmatched',
                'id' => null,
            ];
        }

        if (! array_key_exists($normalized, $index)) {
            return [
                'status' => 'unmatched',
                'id' => null,
            ];
        }

        if ($index[$normalized] === null) {
            return [
                'status' => 'ambiguous',
                'id' => null,
            ];
        }

        return [
            'status' => 'matched',
            'id' => $index[$normalized],
        ];
    }

    /**
     * Normalize CPU names.
     */
    private function normalizeCpu(string $name): string
    {
        // Remove Intel trademark notation.
        $name = preg_replace(
            '/\((?:r|tm)\)/iu',
            '',
            $name
        );

        $name = $this->prepareName($name);

        // Remove CPU frequency information.
        $name = preg_replace(
            '/\s*@\s*[\d.]+\s*(?:ghz|mhz)\b.*$/u',
            '',
            $name
        );

        // Remove CPU generation prefixes.
        $name = preg_replace(
            '/^\d+(?:st|nd|rd|th)\s+gen(?:eration)?\s+(?=intel\s+core\b)/u',
            '',
            $name
        );

        // Remove integrated GPU suffix.
        $name = preg_replace(
            '/\s+with\s+radeon\s+graphics$/u',
            '',
            $name
        );

        $name = preg_replace(
            '/\s+(?:with|w\/)\s+radeon\s+vega(?:\s+mobile)?\s+(?:graphics|gfx)$/u',
            '',
            $name
        );

        $name = preg_replace(
            '/\s+apu\s+with\s+radeon\s+hd\s+graphics$/u',
            '',
            $name
        );

        $name = preg_replace(
            '/\s+radeon\s+r\d\s*,?\s*\d+\s+compute\s+cores?\s+\d+c\s+plus\s+\d+g$/u',
            '',
            $name
        );

        $name = preg_replace(
            '/\b(e[357])[\s-]?(\d{4})\b/u',
            '$1 $2',
            $name
        );

        if (preg_match('/\bxeon\b/u', $name) === 1) {
            $name = preg_replace('/\s+0$/u', '', $name);
        }

        $name = preg_replace(
            '/\s+desktop\s+kit$/u',
            '',
            $name
        );

        // Remove descriptive CPU labels that are not part of the model.
        $name = preg_replace(
            '/\b(?:cpu|processor|apu)\b/u',
            '',
            $name
        );
        $name = trim($name);

        // Remove numeric core-count suffixes.
        $name = preg_replace(
            '/\s+\d+\s*[- ]?cores?\s*(?:processor|cpu)?$/u',
            '',
            $name
        );

        // Remove written-number core-count suffixes.
        $coreNumbers = implode('|', [
            'twenty four',
            'twenty two',
            'twenty one',
            'thirty two',
            'twenty eight',
            'nineteen',
            'eighteen',
            'seventeen',
            'sixteen',
            'fifteen',
            'fourteen',
            'thirteen',
            'twelve',
            'eleven',
            'ten',
            'nine',
            'eight',
            'seven',
            'six',
            'five',
            'four',
            'three',
            'two',
            'one',
            'twenty',
        ]);

        $name = preg_replace(
            '/\s+(?:'.$coreNumbers.')\s*[- ]?cores?\s*(?:processor|cpu)?$/u',
            '',
            $name
        );

        // Remove trailing Processor.
        $name = preg_replace(
            '/\s+\bprocessor\b$/u',
            '',
            $name
        );

        $name = preg_replace(
            '/\s+(?:dual|quad|hexa|octa|deca)\s*[- ]?cores?$/u',
            '',
            $name
        );

        // Remove known CPU architecture labels.
        $name = preg_replace_callback(
            '/\s*\(([^()]*)\)$/u',
            function ($matches) {
                $architecture = $this->normalizeCharacters(
                    $matches[1]
                );
                $architecture = trim(explode(',', $architecture, 2)[0]);

                $knownArchitectures = array_map(
                    fn ($item) => $this->normalizeCharacters($item),
                    self::CPU_ARCHITECTURES
                );

                if (in_array($architecture, $knownArchitectures, true)) {
                    return '';
                }

                return $matches[0];
            },
            $name
        );

        // Remove descriptive Extreme Edition suffix.
        $name = preg_replace(
            '/\s+extreme\s+edition$/u',
            '',
            $name
        );

        $name = preg_replace(
            '/\s+black\s+edition$/u',
            '',
            $name
        );

        return $this->normalizeCharacters($name);
    }

    /**
     * Normalize GPU names.
     */
    private function normalizeGpu(string $name): string
    {
        $name = $this->prepareName($name);

        $name = preg_replace(
            '/\s*\(\s*display\s*\)$/u',
            '',
            $name
        );

        // Remove Blender compute backend prefix.
        //
        // Examples:
        // OPTIX NVIDIA GeForce RTX 3070
        // CUDA NVIDIA GeForce RTX 3060
        // HIP AMD Radeon RX 6800 XT
        //
        // Backend information is not part of the GPU model name.
        $backendPattern = '/^(?:'
            .implode('|', array_map(
                fn ($backend) => preg_quote($backend, '/'),
                self::GPU_BACKENDS
            ))
            .')\s+/u';

        $name = preg_replace(
            $backendPattern,
            '',
            $name,
            1
        );

        // Remove vendor prefixes only when the product family is explicit.
        $name = preg_replace(
            '/^nvidia\s+(?=(?:'
                .implode('|', self::GPU_ARCHITECTURES)
                .'|a\d+[a-z]?|t\d+[a-z]?)\b)/u',
            '',
            $name
        );

        // Remove AMD vendor prefix when followed by Radeon.
        $name = preg_replace(
            '/^amd\s+(?=radeon\b)/u',
            '',
            $name
        );

        $name = preg_replace(
            '/^amd\s+(?=firepro\b)/u',
            '',
            $name
        );

        $name = preg_replace(
            '/^intel\s+/u',
            '',
            $name
        );

        // Convert Blender's explicit laptop labels without losing model variants.
        $name = preg_replace(
            '/\s+laptop\s+gpu$/u',
            ' mobile',
            $name
        );

        $name = preg_replace(
            '/\s+with\s+(max[\s-]?q)\s+design$/u',
            ' $1',
            $name
        );

        $name = preg_replace(
            '/\s+compute\s+engine$/u',
            '',
            $name
        );

        $name = preg_replace(
            '/^a100[-\s]+(sxm4|pcie)[-\s]+(\d+)\s*gb$/u',
            'a100 $1 $2 gb',
            $name
        );

        $name = preg_replace(
            '/\s*\(\s*gpu\s*\)$/u',
            '',
            $name
        );

        $name = preg_replace(
            '/\s*\[\s*0x[0-9a-f]+\s*\]$/u',
            '',
            $name
        );

        if (preg_match('/\[[^\]]+\]/u', $name, $matches) === 1
            && ! str_contains($matches[0], '/')
            && ! str_contains($matches[0], '0x')) {
            $name = trim($matches[0], '[] ');
        }

        // Remove generic trailing Graphics.
        $name = preg_replace(
            '/\s+graphics$/u',
            '',
            $name
        );

        // Remove generic trailing Series.
        $name = preg_replace(
            '/\s+series$/u',
            '',
            $name
        );

        return $this->normalizeCharacters($name);
    }

    private function prepareName(string $name): string
    {
        $name = html_entity_decode(
            $name,
            ENT_QUOTES | ENT_HTML5,
            'UTF-8'
        );

        $name = preg_replace('/\((?:r|tm)\)/iu', '', $name);
        $name = mb_strtolower($name, 'UTF-8');

        $name = str_replace('+', ' plus ', $name);

        $name = preg_replace(
            '/(?<=\d)\s*(gb|mb|tb)\b/u',
            ' $1',
            $name
        );

        $name = preg_replace(
            '/(?<=\d)(?:gb|mb|tb)\b/u',
            ' $0',
            $name
        );

        $name = preg_replace('/\s+/u', ' ', $name);

        return trim($name);
    }

    private function normalizeCharacters(string $name): string
    {
        $name = preg_replace('/[^a-z0-9]+/u', ' ', $name);

        $name = preg_replace('/\s+/u', ' ', $name);

        return trim($name);
    }
}
