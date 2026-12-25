<?php

namespace App\Helpers;

use App\Support\ResponsiveUploads;

class ImageAssets
{
    private static $byOutputPath;

    private static function entry(string $value): ?array
    {
        $host = parse_url($value, PHP_URL_HOST);
        if ($host && $host !== parse_url(config('app.url'), PHP_URL_HOST)) {
            return null;
        }

        $path = ltrim((string) parse_url($value, PHP_URL_PATH), '/');
        $assets = config('image_assets', []);
        if (isset($assets[$path])) {
            return $assets[$path];
        }

        if (self::$byOutputPath === null) {
            self::$byOutputPath = [];
            foreach ($assets as $entry) {
                self::$byOutputPath[$entry['src']] = $entry;
            }
        }

        return self::$byOutputPath[$path] ?? null;
    }

    public static function url($path): string
    {
        $path = (string) $path;
        $entry = self::entry($path);
        return asset($entry['src'] ?? $path);
    }

    public static function srcset($path): string
    {
        $entry = self::entry((string) $path) ?? ResponsiveUploads::entry((string) $path);
        if (!$entry || empty($entry['variants'])) {
            return self::url($path);
        }

        $sources = [];
        foreach ($entry['variants'] as $width => $src) {
            $sources[] = asset($src) . ' ' . $width . 'w';
        }
        return implode(', ', $sources);
    }

    public static function attributes($path, string $sizes, bool $hasWidth = false, bool $hasHeight = false, bool $hasSrcset = false): string
    {
        // Images uploaded in admin are not in the config; they get their own copies.
        $entry = self::entry((string) $path) ?? ResponsiveUploads::entry((string) $path);
        if (!$entry) {
            return '';
        }

        $attributes = [];
        if (!$hasWidth) {
            $attributes[] = 'width="' . $entry['width'] . '"';
        }
        if (!$hasHeight) {
            $attributes[] = 'height="' . $entry['height'] . '"';
        }
        if (!$hasSrcset && !empty($entry['variants'])) {
            $attributes[] = 'srcset="' . e(self::srcset($path)) . '"';
            $attributes[] = 'sizes="' . e($sizes) . '"';
        }
        return implode(' ', $attributes);
    }

    public static function prepareContentImage(\DOMElement $image): void
    {
        $src = $image->getAttribute('src');
        $entry = self::entry($src);
        if ($entry) {
            $image->setAttribute('src', self::url($src));
            if (!$image->hasAttribute('width')) {
                $image->setAttribute('width', (string) $entry['width']);
            }
            if (!$image->hasAttribute('height')) {
                $image->setAttribute('height', (string) $entry['height']);
            }
            if (!$image->hasAttribute('srcset') && !empty($entry['variants'])) {
                $image->setAttribute('srcset', self::srcset($src));
                $image->setAttribute('sizes', '(max-width: 768px) 100vw, 800px');
            }
        }
        if (!$image->hasAttribute('loading')) {
            $image->setAttribute('loading', 'lazy');
        }
        if (!$image->hasAttribute('decoding')) {
            $image->setAttribute('decoding', 'async');
        }
    }
}
