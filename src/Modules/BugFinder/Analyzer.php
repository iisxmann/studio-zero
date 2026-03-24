<?php

declare(strict_types=1);

namespace StudioZero\Modules\BugFinder;

use StudioZero\AI\Bridge;
use StudioZero\CLI\Output;
use StudioZero\CLI\Prompt;

class Analyzer
{
    private array $config;

    private array $supportedExtensions = ['php', 'py', 'js', 'ts', 'java', 'c', 'cpp', 'go', 'rb'];

    public function __construct(array $config)
    {
        $this->config = $config;
    }

    public function run(): void
    {
        Output::header('Bug Finder');

        $filePath = Prompt::ask('Enter the path to the file you want to analyze');

        if (!file_exists($filePath)) {
            Output::error('File not found: ' . $filePath);
            return;
        }

        $ext = pathinfo($filePath, PATHINFO_EXTENSION);
        if (!in_array($ext, $this->supportedExtensions, true)) {
            Output::warning('File type may not be fully supported. Proceeding anyway.');
        }

        $code = file_get_contents($filePath) ?: '';

        if (trim($code) === '') {
            Output::error('File is empty.');
            return;
        }

        Output::spinner('Analyzing code with Qwen2.5');

        $bridge = new Bridge($this->config);
        $result = $bridge->run('code/analyze.py', [
            'code'     => $code,
            'language' => $ext,
        ]);

        Output::blank();
        Output::section('Analysis Results');

        if (!empty($result['issues'])) {
            foreach ($result['issues'] as $issue) {
                Output::warning("[Line {$issue['line']}] {$issue['message']}");
            }
        } else {
            Output::success('No issues found.');
        }

        if (!empty($result['suggestions'])) {
            Output::section('Suggestions');
            foreach ($result['suggestions'] as $suggestion) {
                Output::info($suggestion);
            }
        }

        Output::blank();
    }
}
