<?php

namespace Tests\Unit;

use App\Models\Post;
use PHPUnit\Framework\TestCase;

/**
 * Regression corpus for Post::sanitizeHtml().
 *
 * Every payload below was verified to bypass the previous regex
 * sanitizer (no-whitespace event handlers, entity/tab-obfuscated
 * javascript: URLs, data:/vbscript: schemes, dangerous inline
 * styles, srcset smuggling). They must stay blocked.
 */
class PostSanitizeTest extends TestCase
{
    public function test_no_whitespace_event_handler_is_removed(): void
    {
        $out = Post::sanitizeHtml('<img src="x"onerror="alert(1)">');
        $this->assertStringNotContainsString('onerror', $out);
        $this->assertStringNotContainsString('alert', $out);

        $out = Post::sanitizeHtml('<p class="a"onclick="alert(1)">z</p>');
        $this->assertStringNotContainsString('onclick', $out);
    }

    public function test_obfuscated_javascript_urls_are_neutralized(): void
    {
        $payloads = [
            '<a href="&#106;avascript:alert(1)">x</a>',
            '<a href="javascript&#58;alert(1)">x</a>',
            '<a href="&#x6A;avascript:alert(1)">x</a>',
            '<a href="jav&#10;ascript:alert(1)">x</a>',
            "<a href=\"jav\tascript:alert(1)\">x</a>",
            '<a href="JaVaScRiPt:alert(1)">x</a>',
        ];

        foreach ($payloads as $payload) {
            $this->assertStringContainsString(
                'href="#"',
                Post::sanitizeHtml($payload),
                "Payload not neutralized: {$payload}"
            );
        }
    }

    public function test_non_allowlisted_schemes_are_neutralized(): void
    {
        $this->assertStringContainsString(
            'href="#"',
            Post::sanitizeHtml('<a href="data:text/html,<script>alert(1)</script>">x</a>')
        );
        $this->assertStringContainsString(
            'href="#"',
            Post::sanitizeHtml('<a href="vbscript:msgbox(1)">x</a>')
        );
    }

    public function test_script_and_svg_are_dropped_with_contents(): void
    {
        $out = Post::sanitizeHtml('<p>ok</p><script>alert(1)</script>');
        $this->assertSame('<p>ok</p>', trim($out));

        $out = Post::sanitizeHtml('<svg onload="alert(1)"><a xlink:href="javascript:alert(1)"><text>x</text></a></svg>');
        $this->assertStringNotContainsString('svg', $out);
        $this->assertStringNotContainsString('javascript', $out);
    }

    public function test_dangerous_styles_are_removed_but_safe_ones_kept(): void
    {
        $this->assertStringNotContainsString(
            'position',
            Post::sanitizeHtml('<p style="position:fixed;inset:0">z</p>')
        );
        $this->assertStringNotContainsString(
            'javascript',
            Post::sanitizeHtml('<p style="background:url(javascript:alert(1))">z</p>')
        );
        $this->assertStringNotContainsString(
            'expression',
            Post::sanitizeHtml('<p style="x:expr&#101;ssion(alert(1))">z</p>')
        );
        $this->assertStringContainsString(
            'text-align:center',
            Post::sanitizeHtml('<p style="text-align:center">ok</p>')
        );
    }

    public function test_non_allowlisted_attributes_are_removed(): void
    {
        $out = Post::sanitizeHtml('<img srcset="javascript:alert(1)" src="a.jpg">');
        $this->assertStringNotContainsString('srcset', $out);
        $this->assertStringContainsString('src="a.jpg"', $out);
    }

    public function test_gt_inside_quoted_attribute_value_is_not_mangled(): void
    {
        $out = Post::sanitizeHtml('<img src="a.jpg" alt="a>b">');
        // Semantically "a>b" (serialized as a&gt;b); the old regex ate the >.
        $this->assertStringContainsString('alt="a', $out);
        $this->assertStringNotContainsString('alt="ab"', $out);
    }

    public function test_legit_content_survives(): void
    {
        $out = Post::sanitizeHtml('<p>Test <strong>đậm</strong> chó mèo</p>');
        $this->assertStringContainsString('<strong>đậm</strong>', $out);
        $this->assertStringContainsString('chó mèo', $out);

        $out = Post::sanitizeHtml('<a href="https://example.com" onclick="x()">y</a>');
        $this->assertStringContainsString('href="https://example.com"', $out);
        $this->assertStringNotContainsString('onclick', $out);

        $out = Post::sanitizeHtml('<a href="https://e.com" target="_blank">x</a>');
        $this->assertStringContainsString('rel="noopener noreferrer"', $out);
    }

    public function test_disallowed_wrapper_tags_are_unwrapped_not_dropped(): void
    {
        $out = Post::sanitizeHtml('<font color="red">hello</font>');
        $this->assertStringContainsString('hello', $out);
        $this->assertStringNotContainsString('<font', $out);
    }
}
