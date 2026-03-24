<?php

declare(strict_types=1);

namespace StudioZero\Util;

use RuntimeException;

class Config
{
    private static array $cache = [];

    public static function load(string $path): array
    {
        if (isset(self::$cache[$path])) {
            return self::$cache[$path];
        }

        if (!file_exists($path)) {
            throw new RuntimeException("Config file not found: {$path}");
        }

        $data = require $path;

        if (!is_array($data)) {
            throw new RuntimeException("Config file must return an array: {$path}");
        }

        self::$cache[$path] = $data;

        return $data;
    }

    public static function get(string $path, string $key, mixed $default = null): mixed
    {
        $config = self::load($path);
        return $config[$key] ?? $default;
    }
}
