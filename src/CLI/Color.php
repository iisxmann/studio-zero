<?php

declare(strict_types=1);

namespace StudioZero\CLI;

class Color
{
    public const RESET   = "\033[0m";
    public const BOLD    = "\033[1m";
    public const DIM     = "\033[2m";

    public const BLACK   = "\033[30m";
    public const RED     = "\033[31m";
    public const GREEN   = "\033[32m";
    public const YELLOW  = "\033[33m";
    public const BLUE    = "\033[34m";
    public const MAGENTA = "\033[35m";
    public const CYAN    = "\033[36m";
    public const WHITE   = "\033[37m";

    public const BG_BLACK   = "\033[40m";
    public const BG_BLUE    = "\033[44m";
    public const BG_MAGENTA = "\033[45m";
    public const BG_CYAN    = "\033[46m";

    public static function apply(string $text, string ...$codes): string
    {
        return implode('', $codes) . $text . self::RESET;
    }

    public static function success(string $text): string
    {
        return self::apply($text, self::GREEN, self::BOLD);
    }

    public static function error(string $text): string
    {
        return self::apply($text, self::RED, self::BOLD);
    }

    public static function warning(string $text): string
    {
        return self::apply($text, self::YELLOW);
    }

    public static function info(string $text): string
    {
        return self::apply($text, self::CYAN);
    }

    public static function highlight(string $text): string
    {
        return self::apply($text, self::MAGENTA, self::BOLD);
    }

    public static function dim(string $text): string
    {
        return self::apply($text, self::DIM);
    }
}
