<?php

declare(strict_types=1);

namespace StudioZero\AI;

class ImageEngine
{
    private Bridge $bridge;

    public function __construct(Bridge $bridge)
    {
        $this->bridge = $bridge;
    }

    public function generate(string $prompt, string $outputPath, int $steps = 12): string
    {
        $result = $this->bridge->run('image/generate.py', [
            'prompt'      => $prompt,
            'output_path' => $outputPath,
            'steps'       => $steps,
        ]);

        return $result['path'] ?? $outputPath;
    }

    public function classify(string $imagePath): array
    {
        $result = $this->bridge->run('image/classify.py', [
            'image_path' => $imagePath,
        ]);

        return $result['labels'] ?? [];
    }
}
