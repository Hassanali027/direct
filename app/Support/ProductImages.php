<?php

namespace App\Support;

use Illuminate\Support\Str;

/**
 * A product's images in display order, each with its alt text and caption.
 *
 * The files stay in the `image` (featured) and `images` (gallery) columns.
 * `image_details` is a JSON list of {path, alt, caption}; its order is the
 * order chosen in admin. Products saved before that column existed show the
 * featured image first and then the gallery, as before.
 */
class ProductImages
{
    /** Path relative to the public folder. */
    public static function normalize($path): string
    {
        $path = trim((string) $path);
        if ($path === '') {
            return '';
        }

        return Str::startsWith($path, ['storage/', 'uploads/', 'images/']) ? $path : 'storage/' . $path;
    }

    /** Decode a JSON column that may already be an array. */
    public static function decode($value): array
    {
        if (is_string($value)) {
            $value = json_decode($value, true);
        }

        return is_array($value) ? $value : [];
    }

    /**
     * @return array<int, array{path:string, raw:string, alt:string, caption:string, featured:bool, in_gallery:bool}>
     */
    public static function forProduct(array $product): array
    {
        $images = [];

        $featured = self::normalize($product['image'] ?? '');
        if ($featured !== '') {
            $images[$featured] = ['raw' => (string) $product['image'], 'featured' => true, 'in_gallery' => false];
        }
        foreach (self::decode($product['images'] ?? null) as $raw) {
            $path = is_string($raw) ? self::normalize($raw) : '';
            if ($path !== '') {
                $images[$path] = ['raw' => $raw, 'featured' => $path === $featured, 'in_gallery' => true];
            }
        }

        $details = [];
        foreach (self::decode($product['image_details'] ?? null) as $detail) {
            $path = is_array($detail) ? self::normalize($detail['path'] ?? '') : '';
            if ($path !== '' && isset($images[$path])) {
                $details[$path] = $detail;
            }
        }

        // Saved order first; images without a saved position keep the default one.
        $order = array_keys($details);
        if ($featured !== '' && !isset($details[$featured])) {
            array_unshift($order, $featured);
        }
        $order = array_unique(array_merge($order, array_keys($images)));

        $result = [];
        foreach ($order as $path) {
            $result[] = ['path' => $path] + $images[$path] + [
                'alt' => trim((string) ($details[$path]['alt'] ?? '')),
                'caption' => trim((string) ($details[$path]['caption'] ?? '')),
            ];
        }

        return $result;
    }
}
