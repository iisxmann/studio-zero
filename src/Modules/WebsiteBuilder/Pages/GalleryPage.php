<?php

declare(strict_types=1);

namespace StudioZero\Modules\WebsiteBuilder\Pages;

use StudioZero\AI\TextEngine;
use StudioZero\AI\ImageEngine;
use StudioZero\CLI\Output;

class GalleryPage
{
    private int $imageCount = 6;

    public function build(
        string $siteName,
        string $description,
        TextEngine $text,
        ImageEngine $image,
        string $outDir
    ): array {
        $content = $text->generatePageContent('Gallery', $siteName, $description);
        $images  = [];

        for ($i = 1; $i <= $this->imageCount; $i++) {
            Output::spinner("Generating gallery image {$i}/{$this->imageCount}");
            $prompt    = "Professional photo for {$siteName} gallery, {$description}, high quality, item {$i}";
            $imagePath = $outDir . "/assets/images/gallery-{$i}.png";
            $image->generate($prompt, $imagePath);
            $images[] = "assets/images/gallery-{$i}.png";
        }

        return [
            'key'     => 'gallery',
            'title'   => 'Gallery',
            'content' => $content,
            'type'    => 'gallery',
            'images'  => $images,
        ];
    }
}
