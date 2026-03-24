<?php

declare(strict_types=1);

namespace StudioZero\CLI;

class Output
{
    public static function line(string $text = ''): void
    {
        echo $text . PHP_EOL;
    }

    public static function blank(): void
    {
        echo PHP_EOL;
    }

    public static function success(string $text): void
    {
        echo Color::success('✔ ' . $text) . PHP_EOL;
    }

    public static function error(string $text): void
    {
        echo Color::error('✘ ' . $text) . PHP_EOL;
    }

    public static function warning(string $text): void
    {
        echo Color::warning('⚠ ' . $text) . PHP_EOL;
    }

    public static function info(string $text): void
    {
        echo Color::info('ℹ ' . $text) . PHP_EOL;
    }

    public static function header(string $text): void
    {
        $line = str_repeat('═', strlen($text) + 4);
        echo PHP_EOL;
        echo Color::apply('╔' . $line . '╗', Color::CYAN, Color::BOLD) . PHP_EOL;
        echo Color::apply('║  ' . $text . '  ║', Color::CYAN, Color::BOLD) . PHP_EOL;
        echo Color::apply('╚' . $line . '╝', Color::CYAN, Color::BOLD) . PHP_EOL;
        echo PHP_EOL;
    }

    public static function section(string $text): void
    {
        echo PHP_EOL . Color::apply('── ' . $text . ' ──', Color::YELLOW, Color::BOLD) . PHP_EOL;
    }

    public static function divider(): void
    {
        echo Color::dim(str_repeat('─', 60)) . PHP_EOL;
    }

    public static function spinner(string $message): void
    {
        echo Color::info('⟳ ' . $message . '...') . PHP_EOL;
    }

    public static function banner(): void
    {
        echo PHP_EOL;
        echo Color::apply('  ███████╗████████╗██╗   ██╗██████╗ ██╗ ██████╗      ███████╗███████╗██████╗  ██████╗ ', Color::CYAN, Color::BOLD) . PHP_EOL;
        echo Color::apply('  ██╔════╝╚══██╔══╝██║   ██║██╔══██╗██║██╔═══██╗     ╚════██║██╔════╝██╔══██╗██╔═══██╗', Color::CYAN, Color::BOLD) . PHP_EOL;
        echo Color::apply('  ███████╗   ██║   ██║   ██║██║  ██║██║██║   ██║         ██╔╝█████╗  ██████╔╝██║   ██║', Color::CYAN, Color::BOLD) . PHP_EOL;
        echo Color::apply('  ╚════██║   ██║   ██║   ██║██║  ██║██║██║   ██║        ██╔╝ ██╔══╝  ██╔══██╗██║   ██║', Color::CYAN, Color::BOLD) . PHP_EOL;
        echo Color::apply('  ███████║   ██║   ╚██████╔╝██████╔╝██║╚██████╔╝        ██║  ███████╗██║  ██║╚██████╔╝', Color::CYAN, Color::BOLD) . PHP_EOL;
        echo Color::apply('  ╚══════╝   ╚═╝    ╚═════╝ ╚═════╝ ╚═╝ ╚═════╝         ╚═╝  ╚══════╝╚═╝  ╚═╝ ╚═════╝ ', Color::CYAN, Color::BOLD) . PHP_EOL;
        echo PHP_EOL;
        echo Color::dim('  All-in-one AI-powered creative CLI toolkit') . PHP_EOL;
        echo PHP_EOL;
    }
}
