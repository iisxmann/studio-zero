<?php

declare(strict_types=1);

namespace StudioZero\CLI;

use StudioZero\Modules\WebsiteBuilder\Builder as WebsiteBuilder;
use StudioZero\Modules\MusicGenerator\Generator as MusicGenerator;
use StudioZero\Modules\AudiobookGenerator\Generator as AudiobookGenerator;
use StudioZero\Modules\BugFinder\Analyzer as BugFinder;
use StudioZero\Modules\FileConverter\Converter as FileConverter;
use StudioZero\Modules\VideoConverter\Converter as VideoConverter;

class Menu
{
    private array $config;

    private array $modules = [
        'Website Builder'     => WebsiteBuilder::class,
        'Music Generator'     => MusicGenerator::class,
        'Audiobook Generator' => AudiobookGenerator::class,
        'Bug Finder'          => BugFinder::class,
        'File Converter'      => FileConverter::class,
        'Video Converter'     => VideoConverter::class,
    ];

    public function __construct(array $config)
    {
        $this->config = $config;
    }

    public function run(): void
    {
        Output::banner();

        while (true) {
            $this->showMainMenu();
        }
    }

    private function showMainMenu(): void
    {
        Output::header('Main Menu');

        $labels  = array_keys($this->modules);
        $labels[] = 'Exit';

        $choice = Prompt::choose('Select a module', $labels);

        if ($choice === count($labels) - 1) {
            Output::blank();
            Output::success('Goodbye!');
            exit(0);
        }

        $moduleClass = array_values($this->modules)[$choice];
        $module      = new $moduleClass($this->config);
        $module->run();
    }
}
