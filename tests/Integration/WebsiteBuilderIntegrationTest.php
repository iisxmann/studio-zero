<?php

declare(strict_types=1);

namespace StudioZero\Tests\Integration;

use PHPUnit\Framework\TestCase;
use StudioZero\Util\FileSystem;

class WebsiteBuilderIntegrationTest extends TestCase
{
    private string $tmpDir;

    protected function setUp(): void
    {
        $this->tmpDir = sys_get_temp_dir() . '/sz-integration-' . uniqid();
        FileSystem::makeDir($this->tmpDir);
    }

    protected function tearDown(): void
    {
        if (is_dir($this->tmpDir)) {
            $this->removeDir($this->tmpDir);
        }
    }

    public function testOutputDirectoryIsCreated(): void
    {
        $subDir = $this->tmpDir . '/websites/my-site';
        FileSystem::makeDir($subDir);
        $this->assertDirectoryExists($subDir);
    }

    public function testWriteAndReadFile(): void
    {
        $path    = $this->tmpDir . '/test.html';
        $content = '<h1>Hello</h1>';
        FileSystem::write($path, $content);
        $this->assertSame($content, FileSystem::read($path));
    }

    private function removeDir(string $dir): void
    {
        $items = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($dir, \RecursiveDirectoryIterator::SKIP_DOTS),
            \RecursiveIteratorIterator::CHILD_FIRST
        );
        foreach ($items as $item) {
            $item->isDir() ? rmdir($item->getPathname()) : unlink($item->getPathname());
        }
        rmdir($dir);
    }
}
