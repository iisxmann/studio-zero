<?php

declare(strict_types=1);

namespace StudioZero\Util;

class Logger
{
    private static string $logDir = '';

    public static function setLogDir(string $dir): void
    {
        self::$logDir = $dir;
        FileSystem::makeDir($dir);
    }

    public static function info(string $message): void
    {
        self::write('INFO', $message);
    }

    public static function error(string $message): void
    {
        self::write('ERROR', $message);
    }

    public static function warning(string $message): void
    {
        self::write('WARNING', $message);
    }

    public static function debug(string $message): void
    {
        self::write('DEBUG', $message);
    }

    private static function write(string $level, string $message): void
    {
        $timestamp = date('Y-m-d H:i:s');
        $line      = "[{$timestamp}] [{$level}] {$message}" . PHP_EOL;

        if (self::$logDir !== '') {
            $logFile = self::$logDir . '/studio-zero-' . date('Y-m-d') . '.log';
            file_put_contents($logFile, $line, FILE_APPEND | LOCK_EX);
        }
    }
}
