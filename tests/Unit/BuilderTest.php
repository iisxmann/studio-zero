<?php

declare(strict_types=1);

namespace StudioZero\Tests\Unit;

use PHPUnit\Framework\TestCase;
use StudioZero\Util\Validator;

class BuilderTest extends TestCase
{
    public function testSlugify(): void
    {
        $this->assertSame('my-website', Validator::sanitizeSlug('My Website'));
        $this->assertSame('hello-world', Validator::sanitizeSlug('Hello World!'));
        $this->assertSame('studio-zero', Validator::sanitizeSlug('  Studio Zero  '));
    }

    public function testClampInt(): void
    {
        $this->assertSame(5, Validator::clampInt(5, 1, 10));
        $this->assertSame(1, Validator::clampInt(-3, 1, 10));
        $this->assertSame(10, Validator::clampInt(99, 1, 10));
    }

    public function testIsNotEmpty(): void
    {
        $this->assertTrue(Validator::isNotEmpty('hello'));
        $this->assertFalse(Validator::isNotEmpty(''));
        $this->assertFalse(Validator::isNotEmpty('   '));
    }

    public function testIsSupportedExtension(): void
    {
        $this->assertTrue(Validator::isSupportedExtension('file.php', ['php', 'py']));
        $this->assertFalse(Validator::isSupportedExtension('file.rb', ['php', 'py']));
    }
}
