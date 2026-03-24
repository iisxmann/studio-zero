<?php

declare(strict_types=1);

namespace StudioZero\Tests\Unit;

use PHPUnit\Framework\TestCase;
use StudioZero\AI\Bridge;
use RuntimeException;

class AIBridgeTest extends TestCase
{
    private array $config = [
        'python_bin'  => '/opt/venv/bin/python3',
        'scripts_dir' => '/testbed/studio-zero/scripts',
    ];

    public function testBridgeThrowsOnMissingScript(): void
    {
        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessageMatches('/Script not found/');

        $bridge = new Bridge($this->config);
        $bridge->run('nonexistent/script.py');
    }
}
