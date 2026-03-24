<?php

declare(strict_types=1);

namespace StudioZero\AI;

class TextEngine
{
    private Bridge $bridge;

    public function __construct(Bridge $bridge)
    {
        $this->bridge = $bridge;
    }

    public function generate(string $prompt, int $maxTokens = 512): string
    {
        $result = $this->bridge->run('text/generate.py', [
            'prompt'     => $prompt,
            'max_tokens' => $maxTokens,
        ]);

        return $result['text'] ?? '';
    }

    public function summarize(string $text, int $maxTokens = 150): string
    {
        $result = $this->bridge->run('text/summarize.py', [
            'text'       => $text,
            'max_tokens' => $maxTokens,
        ]);

        return $result['summary'] ?? '';
    }

    public function generatePageContent(string $pageType, string $siteName, string $description): string
    {
        $prompt = "Write professional website content for the {$pageType} page of '{$siteName}'. Description: {$description}. Keep it concise and engaging.";

        return $this->generate($prompt, 400);
    }
}
