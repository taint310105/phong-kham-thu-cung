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

        // Allowed tags for rich text content
        $allowedTags = '<p><br><strong><b><em><i><u><h1><h2><h3><h4><h5><h6><ul><ol><li><a><img><blockquote><pre><code><table><thead><tbody><tr><th><td><div><span>';

        // Strip disallowed tags
        $sanitized = strip_tags($html, $allowedTags);

        // Remove dangerous attributes (on*, javascript:, etc.)
        $sanitized = preg_replace_callback(
            '/<(\w+)([^>]*)>/i',
            function ($matches) {
                $tag = strtolower($matches[1]);
                $attrs = $matches[2];

                // Remove event handlers (onclick, onerror, etc.)
                $attrs = preg_replace('/\s+on\w+\s*=\s*("[^"]*"|\'[^\']*\'|[^\s>]+)/i', '', $attrs);

                // Remove javascript: URLs (replace entire attribute value with #)
                $attrs = preg_replace_callback('/\s*(href|src)\s*=\s*(?:"[^"]*javascript:[^"]*"|\'[^\']*javascript:[^\']*\'|[^\s>]*javascript:[^\s>]*)/i', function ($m) {
                    return ' ' . $m[1] . '="#"';
                }, $attrs);

                // Remove style attributes with expression/javascript
                $attrs = preg_replace_callback('/\s*style\s*=\s*("[^"]*"|\'[^\']*\')/i', function ($m) {
                    $style = strtolower($m[1]);
                    if (strpos($style, 'expression') !== false || strpos($style, 'javascript') !== false || strpos($style, 'vbscript') !== false) {
                        return '';
                    }
                    return $m[0];
                }, $attrs);

                // For <a> tags, ensure rel="noopener noreferrer" for target="_blank"
                if ($tag === 'a' && strpos($attrs, 'target=') !== false && strpos($attrs, 'target="_blank"') !== false) {
                    if (strpos($attrs, 'rel=') === false) {
                        $attrs .= ' rel="noopener noreferrer"';
                    }
                }

                return '<' . $tag . $attrs . '>';
            },
            $sanitized
        );

        return $sanitized;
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