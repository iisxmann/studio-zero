<?php

declare(strict_types=1);

namespace StudioZero\Util;

class Validator
{
    public static function isNotEmpty(string $value): bool
    {
        return trim($value) !== '';
    }

    public static function isValidPath(string $path): bool
    {
        return file_exists($path);
    }

    public static function isWritableDir(string $path): bool
    {
        return is_dir($path) && is_writable($path);
    }

    public static function isSupportedExtension(string $path, array $allowed): bool
    {
        $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));
        return in_array($ext, $allowed, true);
    }

    public static function clampInt(int $value, int $min, int $max): int
    {
        return max($min, min($max, $value));
    }

    public static function sanitizeSlug(string $text): string
    {
        $text = strtolower(trim($text));
        $text = preg_replace('/[^a-z0-9\s-]/', '', $text) ?? $text;
        $text = preg_replace('/[\s-]+/', '-', $text) ?? $text;
        return trim($text, '-');
    }
}
