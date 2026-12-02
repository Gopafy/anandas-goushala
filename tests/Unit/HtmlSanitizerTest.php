<?php

namespace Tests\Unit;

use App\Support\HtmlSanitizer;
use PHPUnit\Framework\TestCase;

class HtmlSanitizerTest extends TestCase
{
    public function test_strips_scripts_handlers_and_js_urls(): void
    {
        $out = HtmlSanitizer::clean('<p onclick="x()">Hi<script>alert(1)</script><a href="javascript:alert(1)">l</a><img src=x onerror=alert(1)><iframe src="//e"></iframe></p>');

        $this->assertStringNotContainsString('script', $out);
        $this->assertStringNotContainsString('onclick', $out);
        $this->assertStringNotContainsString('onerror', $out);
        $this->assertStringNotContainsString('javascript:', $out);
        $this->assertStringNotContainsString('iframe', $out);
    }

    public function test_keeps_normal_formatting_and_safe_links(): void
    {
        $out = HtmlSanitizer::clean('<h2>Title</h2><p><strong>b</strong> <a href="https://example.com">x</a></p>');

        $this->assertStringContainsString('<h2>Title</h2>', $out);
        $this->assertStringContainsString('<strong>b</strong>', $out);
        $this->assertStringContainsString('href="https://example.com"', $out);
        $this->assertStringContainsString('noopener', $out);
    }

    public function test_handles_empty_input(): void
    {
        $this->assertSame('', HtmlSanitizer::clean(null));
        $this->assertSame('', HtmlSanitizer::clean('  '));
    }
}
