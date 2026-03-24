<?php

declare(strict_types=1);

namespace StudioZero\Modules\WebsiteBuilder;

use StudioZero\Util\FileSystem;

class AssetPipeline
{
    private array $config;
    private string $templatesDir;

    public function __construct(array $config)
    {
        $this->config       = $config;
        $this->templatesDir = STUDIO_ZERO_ROOT . '/templates';
    }

    public function copyAssets(string $template, string $outDir): void
    {
        $templateDir = $this->templatesDir . '/website/' . $template;

        if (is_dir($templateDir)) {
            FileSystem::copyDir($templateDir, $outDir . '/assets/css');
        }

        $this->writeBaseCSS($outDir);
        $this->writeTemplateCSS($template, $outDir);
        $this->writeMainJS($outDir);
    }

    private function writeBaseCSS(string $outDir): void
    {
        $css = <<<CSS
*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
body { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; line-height: 1.6; }
.container { max-width: 1100px; margin: 0 auto; padding: 0 1.5rem; }
nav { display: flex; align-items: center; justify-content: space-between; padding: 1rem 2rem; }
nav a { text-decoration: none; margin-left: 1.5rem; font-weight: 500; transition: opacity .2s; }
nav a:hover { opacity: .7; }
.page-section { padding: 5rem 0; }
.page-section h1 { font-size: 2.5rem; margin-bottom: 1.5rem; }
.content { font-size: 1.1rem; max-width: 720px; }
.contact-form { max-width: 600px; margin-top: 2rem; }
.form-group { margin-bottom: 1.2rem; }
.form-group label { display: block; margin-bottom: .4rem; font-weight: 600; }
.form-group input, .form-group textarea { width: 100%; padding: .75rem 1rem; border-radius: 6px; border: 1px solid #ccc; font-size: 1rem; }
.btn { display: inline-block; padding: .75rem 2rem; border-radius: 6px; border: none; cursor: pointer; font-size: 1rem; font-weight: 600; transition: transform .15s; }
.btn:hover { transform: translateY(-2px); }
.gallery-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 1rem; margin-top: 2rem; }
.gallery-item img { width: 100%; height: 220px; object-fit: cover; border-radius: 8px; }
.blog-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 1.5rem; margin-top: 2rem; }
.blog-card { padding: 1.5rem; border-radius: 10px; }
.blog-card h3 { margin-bottom: .5rem; }
.blog-card .date { font-size: .85rem; opacity: .6; }
.blog-card .read-more { display: inline-block; margin-top: 1rem; font-weight: 600; }
.music-player { position: fixed; bottom: 1.5rem; right: 1.5rem; }
.music-player button { padding: .5rem 1rem; border-radius: 20px; border: none; cursor: pointer; font-size: .9rem; }
footer { padding: 2rem; text-align: center; opacity: .7; font-size: .9rem; }
CSS;
        file_put_contents($outDir . '/assets/css/base.css', $css);
    }

    private function writeTemplateCSS(string $template, string $outDir): void
    {
        $themes = [
            'minimal' => ':root{--bg:#fff;--text:#111;--accent:#0070f3;--card:#f5f5f5;--nav-bg:#fff;}body{background:var(--bg);color:var(--text);}nav{background:var(--nav-bg);border-bottom:1px solid #eee;}nav a{color:var(--text);}nav .brand{font-weight:700;font-size:1.3rem;}nav .brand a{color:var(--accent);margin:0;}.btn-primary{background:var(--accent);color:#fff;}.blog-card{background:var(--card);}',
            'modern'  => ':root{--bg:#0f172a;--text:#e2e8f0;--accent:#6366f1;--card:#1e293b;--nav-bg:#0f172a;}body{background:var(--bg);color:var(--text);}nav{background:var(--nav-bg);border-bottom:1px solid #1e293b;}nav a{color:var(--text);}nav .brand{font-weight:700;font-size:1.3rem;}nav .brand a{color:var(--accent);margin:0;}.btn-primary{background:var(--accent);color:#fff;}.blog-card{background:var(--card);}.form-group input,.form-group textarea{background:#1e293b;border-color:#334155;color:var(--text);}',
            'dark'    => ':root{--bg:#18181b;--text:#fafafa;--accent:#f59e0b;--card:#27272a;--nav-bg:#09090b;}body{background:var(--bg);color:var(--text);}nav{background:var(--nav-bg);}nav a{color:var(--text);}nav .brand{font-weight:700;font-size:1.3rem;}nav .brand a{color:var(--accent);margin:0;}.btn-primary{background:var(--accent);color:#18181b;}.blog-card{background:var(--card);}.form-group input,.form-group textarea{background:#27272a;border-color:#3f3f46;color:var(--text);}',
            'classic' => ':root{--bg:#fdf6e3;--text:#073642;--accent:#268bd2;--card:#eee8d5;--nav-bg:#073642;}body{background:var(--bg);color:var(--text);}nav{background:var(--nav-bg);}nav a{color:#fdf6e3;}nav .brand{font-weight:700;font-size:1.3rem;}nav .brand a{color:#fdf6e3;margin:0;}.btn-primary{background:var(--accent);color:#fff;}.blog-card{background:var(--card);}',
        ];

        $css = $themes[$template] ?? $themes['minimal'];
        file_put_contents($outDir . '/assets/css/' . $template . '.css', $css);
    }

    private function writeMainJS(string $outDir): void
    {
        $js = <<<JS
function toggleMusic() {
    const audio = document.getElementById('bg-music');
    const btn   = document.getElementById('music-btn');
    if (audio.paused) {
        audio.play();
        btn.textContent = '♪ Pause Music';
    } else {
        audio.pause();
        btn.textContent = '♪ Play Music';
    }
}

document.addEventListener('DOMContentLoaded', function () {
    const links = document.querySelectorAll('nav a');
    links.forEach(link => {
        if (link.href === window.location.href) {
            link.style.opacity = '1';
            link.style.fontWeight = '700';
        }
    });
});
JS;
        file_put_contents($outDir . '/assets/js/main.js', $js);
    }
}
