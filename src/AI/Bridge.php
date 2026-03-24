<?php

declare(strict_types=1);

namespace StudioZero\AI;

use StudioZero\Util\Logger;
use RuntimeException;

class Bridge
{
    private string $pythonBin;
    private string $scriptsDir;

    public function __construct(array $config)
    {
        $this->pythonBin  = $config['python_bin']  ?? '/opt/venv/bin/python3';
        $this->scriptsDir = $config['scripts_dir'] ?? STUDIO_ZERO_ROOT . '/scripts';
    }

    public function run(string $scriptPath, array $args = [], ?string $stdin = null): array
    {
        $fullPath = $this->scriptsDir . '/' . ltrim($scriptPath, '/');

        if (!file_exists($fullPath)) {
            throw new RuntimeException("Script not found: {$fullPath}");
        }

        $encodedArgs = base64_encode(json_encode($args, JSON_THROW_ON_ERROR));
        $cmd         = escapeshellarg($this->pythonBin) . ' ' . escapeshellarg($fullPath) . ' ' . escapeshellarg($encodedArgs);

        $descriptors = [
            0 => ['pipe', 'r'],
            1 => ['pipe', 'w'],
            2 => ['pipe', 'w'],
        ];

        $process = proc_open($cmd, $descriptors, $pipes);

        if (!is_resource($process)) {
            throw new RuntimeException("Failed to start Python process for: {$scriptPath}");
        }

        if ($stdin !== null) {
            fwrite($pipes[0], $stdin);
        }
        fclose($pipes[0]);

        $stdout = stream_get_contents($pipes[1]);
        $stderr = stream_get_contents($pipes[2]);
        fclose($pipes[1]);
        fclose($pipes[2]);

        $exitCode = proc_close($process);

        if ($exitCode !== 0) {
            Logger::error("Python script failed [{$scriptPath}]: {$stderr}");
            throw new RuntimeException("AI script error: {$stderr}");
        }

        $decoded = json_decode((string) $stdout, true, 512, JSON_THROW_ON_ERROR);

        if (!is_array($decoded)) {
            throw new RuntimeException("Invalid JSON response from script: {$scriptPath}");
        }

        return $decoded;
    }
}
