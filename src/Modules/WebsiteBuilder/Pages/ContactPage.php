<?php

declare(strict_types=1);

namespace StudioZero\Modules\WebsiteBuilder\Pages;

use StudioZero\AI\TextEngine;

class ContactPage
{
    public function build(string $siteName, string $description, TextEngine $text): array
    {
        $content = $text->generatePageContent('Contact', $siteName, $description);

        return [
            'key'     => 'contact',
            'title'   => 'Contact',
            'content' => $content,
            'type'    => 'contact',
            'form'    => $this->buildForm(),
        ];
    }

    private function buildForm(): string
    {
        return <<<HTML
<form class="contact-form" action="#" method="post">
    <div class="form-group">
        <label for="name">Full Name</label>
        <input type="text" id="name" name="name" placeholder="Your name" required>
    </div>
    <div class="form-group">
        <label for="email">Email Address</label>
        <input type="email" id="email" name="email" placeholder="your@email.com" required>
    </div>
    <div class="form-group">
        <label for="subject">Subject</label>
        <input type="text" id="subject" name="subject" placeholder="How can we help?">
    </div>
    <div class="form-group">
        <label for="message">Message</label>
        <textarea id="message" name="message" rows="6" placeholder="Your message..." required></textarea>
    </div>
    <button type="submit" class="btn btn-primary">Send Message</button>
</form>
HTML;
    }
}
