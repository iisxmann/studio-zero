<?php

declare(strict_types=1);

namespace StudioZero\Modules\AudiobookGenerator;

use StudioZero\AI\Bridge;
use StudioZero\AI\AudioEngine;
use StudioZero\CLI\Output;
use StudioZero\CLI\Prompt;
use StudioZero\Util\FileSystem;

class Generator
{
    private array $config;

    public function __construct(array $config)
    {
        $this->config = $config;
    }

    public function run(): void
    {
        Output::header('Audiobook Generator');

        $sourceType = Prompt::choose('Input source', ['Type text manually', 'Read from file']);

        $text = '';
        if ($sourceType === 0) {
            $text = Prompt::ask('Enter the text to convert to speech');
        } else {
            $filePath = Prompt::ask('Enter the path to your text file');
            if (file_exists($filePath)) {
                $text = file_get_contents($filePath) ?: '';
            } else {
                Output::error('File not found.');
                return;
            }
        }

        if (trim($text) === '') {
            Output::error('No text provided.');
            return;
        }

        $name    = Prompt::ask('Output file name', 'audiobook');
        $outPath = $this->config['output_dir'] . '/audio/' . $name . '.wav';

        Output::spinner('Generating audio with Piper TTS');

        $bridge = new Bridge($this->config);
        $engine = new AudioEngine($bridge);
        $engine->textToSpeech($text, $outPath);

        Output::success("Audiobook generated: {$outPath}");
        Output::blank();
    }
}
