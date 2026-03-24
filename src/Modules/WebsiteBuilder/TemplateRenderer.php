<?php

declare(strict_types=1);

namespace StudioZero\Modules\WebsiteBuilder;

use StudioZero\Util\FileSystem;

class TemplateRenderer
{
    private array $config;
    private string $templatesDir;

    public function __construct(array $config)
    {
        $this->config       = $config;
        $this->templatesDir = STUDIO_ZERO_ROOT . '/templates';
    }

    public function render(
        string $siteName,
        string $siteType,
        string $template,
        array $pages,
        array $pageOrder,
        string $outDir,
        bool $withMusic
    ): void {
        $nav    = $this->buildNav($siteName, $pageOrder, $pages);
        $footer = $this->loadPartial('footer.html', ['site_name' => $siteName]);

        foreach ($pageOrder as $pageKey) {
            $page    = $pages[$pageKey];
            $body    = $this->renderPageBody($page);
            $music   = $withMusic ? $this->buildMusicPlayer() : '';
            $html    = $this->wrapLayout($siteName, $page['title'], $template, $nav, $body, $footer, $music);
            $outFile = $outDir . '/' . ($pageKey === 'home' ? 'index' : $pageKey) . '.html';
            file_put_contents($outFile, $html);
        }
    }

    private function renderPageBody(array $page): string
    {
        return match ($page['type']) {
            'contact' => $this->renderContact($page),
            'gallery' => $this->renderGallery($page),
            'blog'    => $this->renderBlog($page),
            default   => $this->renderGeneric($page),
        };
    }

    private function renderGeneric(array $page): string
    {
        return "<section class=\"page-section\"><div class=\"container\"><h1>{$page['title']}</h1><div class=\"content\">{$page['content']}</div></div></section>";
    }

    private function renderContact(array $page): string
    {
        $partial = $this->loadPartial('contact-form.html');
        return "<section class=\"page-section\"><div class=\"container\"><h1>{$page['title']}</h1><p>{$page['content']}</p>{$page['form']}</div></section>";
    }

    private function renderGallery(array $page): string
    {
        $items = '';
        foreach ($page['images'] as $src) {
            $items .= "<div class=\"gallery-item\"><img src=\"{$src}\" alt=\"Gallery image\" loading=\"lazy\"></div>";
        }
        $partial = $this->loadPartial('gallery-grid.html', ['items' => $items]);
        return "<section class=\"page-section\"><div class=\"container\"><h1>{$page['title']}</h1><p>{$page['content']}</p><div class=\"gallery-grid\">{$items}</div></div></section>";
    }

    private function renderBlog(array $page): string
    {
        $cards = '';
        foreach ($page['posts'] as $post) {
            $cards .= "<article class=\"blog-card\"><h3>{$post['title']}</h3><span class=\"date\">{$post['date']}</span><p>{$post['excerpt']}</p><a href=\"#\" class=\"read-more\">Read more</a></article>";
        }
        return "<section class=\"page-section\"><div class=\"container\"><h1>{$page['title']}</h1><p>{$page['content']}</p><div class=\"blog-grid\">{$cards}</div></div></section>";
    }

    private function buildNav(string $siteName, array $pageOrder, array $pages): string
    {
        $links = '';
        foreach ($pageOrder as $key) {
            $href   = $key === 'home' ? 'index.html' : "{$key}.html";
            $label  = $pages[$key]['title'];
            $links .= "<a href=\"{$href}\">{$label}</a>";
        }

        return $this->loadPartial('nav.html', [
            'site_name' => $siteName,
            'links'     => $links,
        ]);
    }

    private function buildMusicPlayer(): string
    {
        return '<div class="music-player"><audio id="bg-music" loop><source src="assets/audio/background.wav" type="audio/wav"></audio><button onclick="toggleMusic()" id="music-btn">♪ Play Music</button></div>';
    }

    private function loadPartial(string $name, array $vars = []): string
    {
        $path = $this->templatesDir . '/partials/' . $name;
        if (!file_exists($path)) {
            return '';
        }
        $content = file_get_contents($path) ?: '';
        foreach ($vars as $key => $value) {
            $content = str_replace("{{$key}}", $value, $content);
        }
        return $content;
    }

    private function wrapLayout(
        string $siteName,
        string $pageTitle,
        string $template,
        string $nav,
        string $body,
        string $footer,
        string $music
    ): string {
        $cssPath = "assets/css/{$template}.css";
        return <<<HTML
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{$pageTitle} - {$siteName}</title>
    <link rel="stylesheet" href="assets/css/base.css">
    <link rel="stylesheet" href="{$cssPath}">
</head>
<body class="theme-{$template}">
{$nav}
<main>
{$body}
</main>
{$footer}
{$music}
<script src="assets/js/main.js"></script>
</body>
</html>
HTML;
    }
}
