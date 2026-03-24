<?php

declare(strict_types=1);

namespace StudioZero\Modules\WebsiteBuilder;

use StudioZero\AI\Bridge;
use StudioZero\AI\TextEngine;
use StudioZero\AI\ImageEngine;
use StudioZero\AI\MusicEngine;
use StudioZero\CLI\Output;
use StudioZero\CLI\Prompt;
use StudioZero\Util\FileSystem;

class Builder
{
    private array $config;
    private TextEngine $text;
    private ImageEngine $image;
    private MusicEngine $music;

    private array $siteTypes = ['Portfolio', 'Blog', 'Landing Page', 'Business'];

    private array $templates = ['minimal', 'modern', 'dark', 'classic'];

    private array $availablePages = [
        'home'     => 'Home',
        'about'    => 'About',
        'services' => 'Services',
        'blog'     => 'Blog',
        'gallery'  => 'Gallery',
        'contact'  => 'Contact',
    ];

    public function __construct(array $config)
    {
        $this->config = $config;
        $bridge       = new Bridge($config);
        $this->text   = new TextEngine($bridge);
        $this->image  = new ImageEngine($bridge);
        $this->music  = new MusicEngine($bridge);
    }

    public function run(): void
    {
        Output::header('Website Builder');

        $siteName    = Prompt::ask('Enter your site name', 'My Website');
        $description = Prompt::ask('Brief description of your site');

        $typeIndex = Prompt::choose('Select site type', $this->siteTypes);
        $siteType  = $this->siteTypes[$typeIndex];

        $pageLabels  = array_values($this->availablePages);
        $pageIndexes = Prompt::multiChoice('Select pages to include', $pageLabels);

        if (empty($pageIndexes)) {
            $pageIndexes = [0];
        }

        $selectedPages = [];
        $pageKeys      = array_keys($this->availablePages);
        foreach ($pageIndexes as $idx) {
            $selectedPages[] = $pageKeys[$idx];
        }

        $templateIndex = Prompt::choose('Select a template', $this->templates);
        $template      = $this->templates[$templateIndex];

        $withMusic = Prompt::confirm('Add background music?', false);
        $musicPrompt = '';
        if ($withMusic) {
            $musicPrompt = Prompt::ask('Describe the music mood', 'calm and professional');
        }

        Output::blank();
        Output::spinner('Building your website with AI');

        $factory  = new PageFactory($this->config);
        $renderer = new TemplateRenderer($this->config);
        $pipeline = new AssetPipeline($this->config);

        $slug    = $this->slugify($siteName);
        $outDir  = $this->config['output_dir'] . '/websites/' . $slug;
        FileSystem::makeDir($outDir);
        FileSystem::makeDir($outDir . '/assets/css');
        FileSystem::makeDir($outDir . '/assets/js');
        FileSystem::makeDir($outDir . '/assets/images');
        FileSystem::makeDir($outDir . '/assets/audio');

        $pages = [];
        foreach ($selectedPages as $pageKey) {
            Output::spinner("Generating {$this->availablePages[$pageKey]} page content");
            $page    = $factory->create($pageKey, $siteName, $description, $this->text, $this->image, $outDir);
            $pages[$pageKey] = $page;
        }

        if ($withMusic && $musicPrompt !== '') {
            Output::spinner('Generating background music');
            $musicPath = $outDir . '/assets/audio/background.wav';
            $this->music->generate($musicPrompt, $musicPath);
        }

        $pipeline->copyAssets($template, $outDir);
        $renderer->render($siteName, $siteType, $template, $pages, $selectedPages, $outDir, $withMusic);

        Output::blank();
        Output::success("Website built successfully!");
        Output::info("Output: {$outDir}");
        Output::blank();
    }

    private function slugify(string $text): string
    {
        $text = strtolower($text);
        $text = preg_replace('/[^a-z0-9\s-]/', '', $text) ?? $text;
        $text = preg_replace('/[\s-]+/', '-', $text) ?? $text;
        return trim($text, '-');
    }
}
