<?php

declare(strict_types=1);

namespace StudioZero\Modules\MusicGenerator;

use StudioZero\AI\Bridge;
use StudioZero\AI\MusicEngine;
use StudioZero\CLI\Output;
use StudioZero\CLI\Prompt;

class Generator
{
    private array $config;

    public function __construct(array $config)
    {
        $this->config = $config;
    }

    public function run(): void
    {
        Output::header('Music Generator');

        $prompt   = Prompt::ask('Describe the music you want to generate', 'calm ambient piano melody');
        $duration = (int) Prompt::ask('Duration in seconds', '15');
        $name     = Prompt::ask('Output file name', 'track');

        Output::spinner('Generating music with MusicGen');

        $bridge  = new Bridge($this->config);
        $engine  = new MusicEngine($bridge);
        $outPath = $this->config['output_dir'] . '/music/' . $name . '.wav';

        $engine->generate($prompt, $outPath, $duration);

        Output::success("Music generated: {$outPath}");
        Output::blank();
    }
}
