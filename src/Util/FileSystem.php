<?php

declare(strict_types=1);

namespace StudioZero\Util;

use RuntimeException;

class FileSystem
{
    public static function makeDir(string $path, int $mode = 0755): void
    {
        if (!is_dir($path) && !mkdir($path, $mode, true) && !is_dir($path)) {
            throw new RuntimeException("Failed to create directory: {$path}");
        }
    }

    public static function ensureDirectories(array $paths): void
    {
        foreach ($paths as $key => $path) {
            if (in_array($key, ['base', 'config', 'scripts', 'templates'], true)) {
                continue;
            }
            self::makeDir($path);
        }
    }

    public static function copyDir(string $source, string $destination): void
    {
        if (!is_dir($source)) {
            return;
        }

        self::makeDir($destination);

        $iterator = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($source, \RecursiveDirectoryIterator::SKIP_DOTS),
            \RecursiveIteratorIterator::SELF_FIRST
        );

        foreach ($iterator as $item) {
            $target = $destination . DIRECTORY_SEPARATOR . $iterator->getSubPathName();
            if ($item->isDir()) {
                self::makeDir($target);
            } else {
                copy($item->getPathname(), $target);
            }
        }
    }

    public static function write(string $path, string $content): void
    {
        self::makeDir(dirname($path));
        file_put_contents($path, $content);
    }

    public static function read(string $path): string
    {
        if (!file_exists($path)) {
            throw new RuntimeException("File not found: {$path}");
        }
        return file_get_contents($path) ?: '';
    }

    public static function extension(string $path): string
    {
        return strtolower(pathinfo($path, PATHINFO_EXTENSION));
    }
}
