<?php

declare(strict_types=1);

namespace StudioZero\Tests\Unit;

use PHPUnit\Framework\TestCase;
use StudioZero\Util\FileSystem;

class ConverterTest extends TestCase
{
    public function testExtension(): void
    {
        $this->assertSame('mp4', FileSystem::extension('/path/to/video.mp4'));
        $this->assertSame('php', FileSystem::extension('script.PHP'));
        $this->assertSame('', FileSystem::extension('no-extension'));
    }

    public function testMakeDirCreatesDirectory(): void
    {
        $dir = sys_get_temp_dir() . '/studio-zero-test-' . uniqid();
        FileSystem::makeDir($dir);
        $this->assertDirectoryExists($dir);
        rmdir($dir);
    }
}
