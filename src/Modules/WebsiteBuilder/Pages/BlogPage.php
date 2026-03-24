<?php

declare(strict_types=1);

namespace StudioZero\Modules\WebsiteBuilder\Pages;

use StudioZero\AI\TextEngine;

class BlogPage
{
    private int $postCount = 3;

    public function build(string $siteName, string $description, TextEngine $text): array
    {
        $intro = $text->generatePageContent('Blog', $siteName, $description);

        $posts = [];
        $topics = [
            "Getting started with {$siteName}",
            "Top tips for {$description}",
            "The future of {$siteName}",
        ];

        foreach (array_slice($topics, 0, $this->postCount) as $topic) {
            $posts[] = [
                'title'   => $topic,
                'excerpt' => $text->generate("Write a short blog post excerpt about: {$topic}", 100),
                'date'    => date('F j, Y', strtotime('-' . rand(1, 30) . ' days')),
            ];
        }

        return [
            'key'     => 'blog',
            'title'   => 'Blog',
            'content' => $intro,
            'type'    => 'blog',
            'posts'   => $posts,
        ];
    }
}
