<?php

declare(strict_types=1);

namespace StudioZero\AI;

class AudioEngine
{
    private Bridge $bridge;

    public function __construct(Bridge $bridge)
    {
        $this->bridge = $bridge;
    }

    public function textToSpeech(string $text, string $outputPath): string
    {
        $result = $this->bridge->run('audio/tts.py', [
            'text'        => $text,
            'output_path' => $outputPath,
        ]);

        return $result['path'] ?? $outputPath;
    }
}
