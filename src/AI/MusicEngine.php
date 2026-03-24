<?php

declare(strict_types=1);

namespace StudioZero\AI;

class MusicEngine
{
    private Bridge $bridge;

    public function __construct(Bridge $bridge)
    {
        $this->bridge = $bridge;
    }

    public function generate(string $prompt, string $outputPath, int $duration = 15): string
    {
        $result = $this->bridge->run('audio/music.py', [
            'prompt'      => $prompt,
            'output_path' => $outputPath,
            'duration'    => $duration,
        ]);

        return $result['path'] ?? $outputPath;
    }
}
