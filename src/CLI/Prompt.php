<?php

declare(strict_types=1);

namespace StudioZero\CLI;

class Prompt
{
    public static function ask(string $question, string $default = ''): string
    {
        $hint = $default !== '' ? Color::dim(" [{$default}]") : '';
        echo Color::YELLOW . '? ' . Color::RESET . $question . $hint . ': ';
        $input = trim((string) fgets(STDIN));

        return $input !== '' ? $input : $default;
    }

    public static function confirm(string $question, bool $default = true): bool
    {
        $hint = $default ? '[Y/n]' : '[y/N]';
        echo Color::YELLOW . '? ' . Color::RESET . $question . ' ' . Color::dim($hint) . ': ';
        $input = strtolower(trim((string) fgets(STDIN)));

        if ($input === '') {
            return $default;
        }

        return in_array($input, ['y', 'yes'], true);
    }

    public static function choose(string $question, array $options, int $default = 0): int
    {
        Output::blank();
        echo Color::YELLOW . '? ' . Color::RESET . $question . PHP_EOL;

        foreach ($options as $index => $label) {
            $num     = $index + 1;
            $marker  = $index === $default ? Color::apply("▶ {$num})", Color::GREEN, Color::BOLD) : Color::dim("  {$num})");
            echo "  {$marker} {$label}" . PHP_EOL;
        }

        Output::blank();
        echo Color::dim('  Enter number') . " [{$default}]: ";
        $input = trim((string) fgets(STDIN));

        if ($input === '') {
            return $default;
        }

        $choice = (int) $input - 1;

        if ($choice < 0 || $choice >= count($options)) {
            Output::warning('Invalid choice, using default.');
            return $default;
        }

        return $choice;
    }

    public static function multiChoice(string $question, array $options): array
    {
        Output::blank();
        echo Color::YELLOW . '? ' . Color::RESET . $question . PHP_EOL;
        echo Color::dim('  Enter numbers separated by commas (e.g. 1,3,4)') . PHP_EOL;

        foreach ($options as $index => $label) {
            $num = $index + 1;
            echo Color::dim("  {$num})") . " {$label}" . PHP_EOL;
        }

        Output::blank();
        echo '  > ';
        $input   = trim((string) fgets(STDIN));
        $parts   = array_map('trim', explode(',', $input));
        $selected = [];

        foreach ($parts as $part) {
            $idx = (int) $part - 1;
            if ($idx >= 0 && $idx < count($options)) {
                $selected[] = $idx;
            }
        }

        return array_unique($selected);
    }
}
