<?php

declare(strict_types=1);

namespace StudioZero\Modules\VideoConverter;

use StudioZero\AI\Bridge;
use StudioZero\CLI\Output;
use StudioZero\CLI\Prompt;

class Converter
{
    private array $config;

    private array $outputFormats = ['mp4', 'webm', 'avi', 'mkv', 'gif'];

    private array $resolutions = ['1920x1080', '1280x720', '854x480', '640x360', 'original'];

    public function __construct(array $config)
    {
        $this->config = $config;
    }

    public function run(): void
    {
        Output::header('Video Converter');

        $inputPath = Prompt::ask('Enter the path to the video file');

        if (!file_exists($inputPath)) {
            Output::error('File not found: ' . $inputPath);
            return;
        }

        $formatIdx  = Prompt::choose('Output format', $this->outputFormats);
        $format     = $this->outputFormats[$formatIdx];

        $resIdx     = Prompt::choose('Output resolution', $this->resolutions);
        $resolution = $this->resolutions[$resIdx];

        $baseName   = pathinfo($inputPath, PATHINFO_FILENAME);
        $suffix     = $resolution !== 'original' ? '_' . str_replace('x', 'p', explode('x', $resolution)[1]) : '';
        $outPath    = $this->config['output_dir'] . '/documents/' . $baseName . $suffix . '.' . $format;

        Output::spinner("Converting video to {$format}" . ($resolution !== 'original' ? " at {$resolution}" : ''));

        $bridge = new Bridge($this->config);
        $result = $bridge->run('media/convert.py', [
            'input_path'  => $inputPath,
            'output_path' => $outPath,
            'from_format' => pathinfo($inputPath, PATHINFO_EXTENSION),
            'to_format'   => $format,
            'resolution'  => $resolution !== 'original' ? $resolution : null,
            'type'        => 'video',
        ]);

        if (!empty($result['path'])) {
            Output::success("Video converted: {$result['path']}");
        } else {
            Output::error('Conversion failed.');
        }

        Output::blank();
    }
}
