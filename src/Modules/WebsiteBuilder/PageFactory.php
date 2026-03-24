<?php

declare(strict_types=1);

namespace StudioZero\Modules\WebsiteBuilder;

use StudioZero\AI\TextEngine;
use StudioZero\AI\ImageEngine;
use StudioZero\Modules\WebsiteBuilder\Pages\ContactPage;
use StudioZero\Modules\WebsiteBuilder\Pages\GalleryPage;
use StudioZero\Modules\WebsiteBuilder\Pages\BlogPage;
use StudioZero\Modules\WebsiteBuilder\Pages\GenericPage;

class PageFactory
{
    private array $config;

    public function __construct(array $config)
    {
        $this->config = $config;
    }

    public function create(
        string $pageKey,
        string $siteName,
        string $description,
        TextEngine $text,
        ImageEngine $image,
        string $outDir
    ): array {
        return match ($pageKey) {
            'contact' => (new ContactPage())->build($siteName, $description, $text),
            'gallery' => (new GalleryPage())->build($siteName, $description, $text, $image, $outDir),
            'blog'    => (new BlogPage())->build($siteName, $description, $text),
            default   => (new GenericPage())->build($pageKey, $siteName, $description, $text),
        };
    }
}
