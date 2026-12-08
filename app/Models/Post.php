<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    protected $fillable = [
        'author_id',
        'category',
        'title',
        'slug',
        'excerpt',
        'content',
        'thumbnail',
        'meta_title',
        'meta_description',
        'meta_keywords',
        'status',
        'views_count',
        'published_at',
    ];

    protected $casts = [
        'views_count' => 'integer',
        'published_at' => 'datetime',
    ];

    /**
     * Sanitize HTML content to prevent XSS attacks.
     * Removes dangerous tags and attributes while preserving safe formatting.
     */
    public static function sanitizeHtml($html)
    {
        if (empty($html)) {
            return $html;
        }

        // Tags allowed in post content.
        $allowedTags = [
            'p', 'br', 'strong', 'b', 'em', 'i', 'u', 's',
            'h1', 'h2', 'h3', 'h4', 'h5', 'h6',
            'ul', 'ol', 'li', 'a', 'img', 'blockquote', 'pre', 'code',
            'table', 'thead', 'tbody', 'tfoot', 'tr', 'th', 'td',
            'div', 'span', 'figure', 'figcaption', 'hr',
        ];

        // Elements removed together with their contents.
        $dropTags = [
            'script', 'style', 'iframe', 'object', 'embed', 'form',
            'input', 'button', 'textarea', 'select', 'svg', 'math',
            'link', 'meta', 'base', 'frame', 'frameset', 'applet',
            'noscript', 'title', 'head',
        ];

        // Attributes allowed on every allowed tag (style is checked separately).
        $globalAttrs = ['class', 'id', 'title'];

        // Extra attributes allowed per tag.
        $tagAttrs = [
            'a' => ['href', 'target', 'rel'],
            'img' => ['src', 'alt', 'width', 'height'],
            'td' => ['colspan', 'rowspan'],
            'th' => ['colspan', 'rowspan'],
            'table' => ['border'],
        ];

        $previous = libxml_use_internal_errors(true);

        $dom = new \DOMDocument('1.0', 'UTF-8');
        $dom->loadHTML(
            '<?xml encoding="UTF-8">' . $html,
            LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD
        );

        libxml_clear_errors();
        libxml_use_internal_errors($previous);

        // Snapshot all elements first: the node list is live during mutation.
        $elements = [];
        foreach ($dom->getElementsByTagName('*') as $element) {
            $elements[] = $element;
        }

        foreach ($elements as $element) {
            $tag = strtolower($element->nodeName);

            if (in_array($tag, $dropTags, true)) {
                $element->parentNode?->removeChild($element);
                continue;
            }

            if (!in_array($tag, $allowedTags, true)) {
                // Unwrap: keep the children, drop the tag itself.
                $parent = $element->parentNode;
                if ($parent !== null) {
                    while ($element->firstChild !== null) {
                        $parent->insertBefore($element->firstChild, $element);
                    }
                    $parent->removeChild($element);
                }
                continue;
            }

            $allowed = array_merge($globalAttrs, $tagAttrs[$tag] ?? []);

            $attrs = [];
            foreach ($element->attributes as $attr) {
                $attrs[] = [$attr->nodeName, $attr->nodeValue];
            }

            foreach ($attrs as [$name, $value]) {
                $lowerName = strtolower($name);

                // Event handlers and anything not on the allowlist
                // (srcset, formaction, ping, xlink:href, ...).
                if (str_starts_with($lowerName, 'on')
                    || (!in_array($lowerName, $allowed, true) && $lowerName !== 'style')) {
                    $element->removeAttribute($name);
                    continue;
                }

                if ($lowerName === 'href' || $lowerName === 'src') {
                    $cleanUrl = self::sanitizeUrl($tag, $lowerName, $value);
                    if ($cleanUrl === null) {
                        $element->removeAttribute($name);
                    } else {
                        $element->setAttribute($name, $cleanUrl);
                    }
                    continue;
                }

                if ($lowerName === 'style' && self::isDangerousStyle($value)) {
                    $element->removeAttribute($name);
                    continue;
                }

                if ($lowerName === 'target' && $tag === 'a'
                    && !in_array($value, ['_blank', '_self', '_parent', '_top'], true)) {
                    $element->removeAttribute($name);
                }
            }

            // New-tab links must not leak window.opener.
            if ($tag === 'a' && $element->getAttribute('target') === '_blank') {
                $rel = array_values(array_filter(array_map('trim', explode(' ', $element->getAttribute('rel')))));
                foreach (['noopener', 'noreferrer'] as $needed) {
                    if (!in_array($needed, $rel, true)) {
                        $rel[] = $needed;
                    }
                }
                $element->setAttribute('rel', implode(' ', $rel));
            }
        }

        $out = '';
        foreach ($dom->childNodes as $child) {
            if ($child->nodeType === XML_PI_NODE) {
                continue; // skip the <?xml encoding> marker
            }
            $out .= $dom->saveHTML($child);
        }

        return $out;
    }

    /**
     * Validate a URL attribute value against a scheme allowlist.
     * The parser already entity-decoded the value; also strip the
     * tab/newline/control characters browsers ignore inside URLs,
     * so obfuscated schemes (java<TAB>script:, &#106;avascript:) are caught.
     * Returns the URL to keep, '#' for neutralized links, or null to drop it.
     */
    protected static function sanitizeUrl($tag, $attr, $value)
    {
        $clean = preg_replace('/[\x00-\x20\x7F]/', '', trim($value));

        if (preg_match('/^([a-z][a-z0-9+.-]*):/i', $clean, $m)) {
            $scheme = strtolower($m[1]);

            if ($tag === 'img' && $attr === 'src'
                && preg_match('#^data:image/(png|jpe?g|gif|webp);base64,#i', $clean)) {
                return $value;
            }

            if (!in_array($scheme, ['http', 'https', 'mailto', 'tel'], true)) {
                return $attr === 'href' ? '#' : null;
            }
        }

        return $value;
    }

    /**
     * Whether an inline style can smuggle script or hijack the whole page.
     */
    protected static function isDangerousStyle($value)
    {
        $style = strtolower(html_entity_decode($value, ENT_QUOTES, 'UTF-8'));

        return preg_match('/expression|javascript|vbscript|url\s*\(|behavior|-moz-binding|[<>]|position\s*:\s*fixed/', $style) === 1;
    }

    /**
     * Get sanitized content.
     */
    public function getSanitizedContentAttribute()
    {
        return self::sanitizeHtml($this->content);
    }

    public function author()
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    public function scopePublished($query)
    {
        return $query->where('status', 'published')
            ->where('published_at', '<=', now());
    }

    public function scopeDraft($query)
    {
        return $query->where('status', 'draft');
    }

    public function scopeCategory($query, $category)
    {
        return $query->where('category', $category);
    }

    public function scopeSearch($query, $keyword)
    {
        return $query->where(function ($q) use ($keyword) {
            $q->where('title', 'like', "%{$keyword}%")
                ->orWhere('excerpt', 'like', "%{$keyword}%")
                ->orWhere('content', 'like', "%{$keyword}%");
        });
    }

    public function getRouteKeyName()
    {
        return 'slug';
    }

    public function incrementViews()
    {
        $this->increment('views_count');
    }
}