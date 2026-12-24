<?php

namespace App\Helpers;

use Illuminate\Support\Str;

class SeoMetadata
{
    public static function canonicalUrl(string $path): string
    {
        $path = trim($path, '/');
        $suffix = $path !== '' && pathinfo($path, PATHINFO_EXTENSION) === '' ? '/' : '';

        return config('seo.origin') . '/' . $path . $suffix;
    }

    public static function text(?string $value): string
    {
        $plain = strip_tags(html_entity_decode($value ?? '', ENT_QUOTES | ENT_HTML5, 'UTF-8'));
        $plain = trim(preg_replace('/\s+/u', ' ', $plain) ?? $plain);

        return preg_replace('/\bThe Rigid Boxes\b/iu', 'Direct Custom Boxes', $plain) ?? $plain;
    }

    public static function forStatic(string $page, ?string $title = null, ?string $description = null): array
    {
        $defaults = config('seo.' . $page);

        return [
            'title' => Str::limit(self::text($title) ?: $defaults['title'], 55, '…'),
            'metaDescription' => Str::limit(self::text($description) ?: $defaults['description'], 155, '…'),
        ];
    }
}
