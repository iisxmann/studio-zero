<?php

declare(strict_types=1);

namespace StudioZero\Modules\FileConverter;

use StudioZero\AI\Bridge;
use StudioZero\CLI\Output;
use StudioZero\CLI\Prompt;

class Converter
{
    private array $config;

    private array $formatMap = [
        'pdf'  => ['docx', 'txt', 'html'],
        'docx' => ['pdf', 'txt', 'html'],
        'txt'  => ['pdf', 'docx'],
        'html' => ['pdf', 'txt'],
        'png'  => ['jpg', 'webp', 'bmp'],
        'jpg'  => ['png', 'webp', 'bmp'],
        'webp' => ['png', 'jpg'],
        'mp3'  => ['wav', 'ogg', 'flac'],
        'wav'  => ['mp3', 'ogg', 'flac'],
    ];

    public function __construct(array $config)
    {
        $this->config = $config;
    }

    public function run(): void
    {
        Output::header('File Converter');

        $inputPath = Prompt::ask('Enter the path to the input file');

        if (!file_exists($inputPath)) {
            Output::error('File not found: ' . $inputPath);
            return;
        }

        $ext      = strtolower(pathinfo($inputPath, PATHINFO_EXTENSION));
        $formats  = $this->formatMap[$ext] ?? [];

        if (empty($formats)) {
            Output::error("Unsupported format: .{$ext}");
            Output::info('Supported formats: ' . implode(', ', array_keys($this->formatMap)));
            return;
        }

        $targetIdx = Prompt::choose('Convert to', $formats);
        $target    = $formats[$targetIdx];

        $baseName  = pathinfo($inputPath, PATHINFO_FILENAME);
        $outPath   = $this->config['output_dir'] . '/documents/' . $baseName . '.' . $target;

        Output::spinner("Converting {$ext} → {$target}");

        $bridge = new Bridge($this->config);
        $result = $bridge->run('media/convert.py', [
            'input_path'  => $inputPath,
            'output_path' => $outPath,
            'from_format' => $ext,
            'to_format'   => $target,
        ]);

        if (!empty($result['path'])) {
            Output::success("File converted: {$result['path']}");
        } else {
            Output::error('Conversion failed.');
        }

        Output::blank();
    }
}
