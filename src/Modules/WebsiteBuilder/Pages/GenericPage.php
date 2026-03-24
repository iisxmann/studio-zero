<?php

declare(strict_types=1);

namespace StudioZero\Modules\WebsiteBuilder\Pages;

use StudioZero\AI\TextEngine;

class GenericPage
{
    public function build(string $pageKey, string $siteName, string $description, TextEngine $text): array
    {
        $title   = ucfirst($pageKey);
        $content = $text->generatePageContent($title, $siteName, $description);

        return [
            'key'     => $pageKey,
            'title'   => $title,
            'content' => $content,
            'type'    => 'generic',
        ];
    }
}
