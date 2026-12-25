<?php

namespace App\Support;

use Illuminate\Support\Str;

/**
 * Small WebP copies of the images uploaded in admin, for srcset.
 *
 * The site's own images are listed in config/image_assets.php; this does the
 * same for uploads, whose names are only known at run time. Copies are kept in
 * public/storage/thumbs. They are made after the response has been sent, so a
 * page never waits for them: until they exist the original file is used. The
 * original is never changed, and replacing it gives the copies new names.
 */
class ResponsiveUploads
{
    private const DIR = 'storage/thumbs';
    private const WIDTHS = [160, 320, 480, 640, 960, 1280];
    private const QUALITY = 80;
    private const MAX_PIXELS = 40000000;

    /** Seconds one request may spend on missing copies after its response. */
    private const TIME_BUDGET = 10;

    private static $queue = [];
    private static $scheduled = false;

    /**
     * Width, height and existing copies of an uploaded image, in the format of
     * config/image_assets.php. Null when there is nothing smaller to offer yet.
     */
    public static function entry(string $url): ?array
    {
        $info = self::info($url);
        if ($info === null) {
            return null;
        }
        if (!is_file(public_path($info['done']))) {
            self::queue($info['path']);

            return null;
        }

        return ['src' => $info['path'], 'width' => $info['width'], 'height' => $info['height'], 'variants' => $info['variants']];
    }

    /** Make the copies of this image once the current response is sent. */
    public static function queue(string $path): void
    {
        self::$queue[$path] = true;
        if (!self::$scheduled) {
            self::$scheduled = true;
            app()->terminating(fn () => self::processQueue());
        }
    }

    /** @return bool whether the copies exist afterwards */
    public static function generate(string $path): bool
    {
        $info = self::info($path);
        if ($info === null) {
            return false;
        }
        if (is_file(public_path($info['done']))) {
            return true;
        }

        $directory = public_path(self::DIR);
        if (!is_dir($directory) && !@mkdir($directory, 0775, true) && !is_dir($directory)) {
            return false;
        }

        @ini_set('memory_limit', '512M');
        $file = public_path($info['path']);
        $image = self::open($file);
        if (!$image) {
            // Remember it, so an unreadable image is not tried on every visit.
            @touch(public_path($info['skip']));

            return false;
        }

        // Copies of an earlier file with the same name are no longer used.
        foreach (glob($directory . '/' . $info['prefix'] . '*') ?: [] as $old) {
            if (!Str::startsWith(basename($old), $info['name'])) {
                @unlink($old);
            }
        }

        // Smallest first: the largest one marks the set as complete.
        foreach ($info['variants'] as $width => $target) {
            $height = max(1, (int) round($info['height'] * $width / $info['width']));
            $copy = imagecreatetruecolor($width, $height);
            imagealphablending($copy, false);
            imagesavealpha($copy, true);
            imagecopyresampled($copy, $image, 0, 0, 0, 0, $width, $height, $info['width'], $info['height']);

            $temporary = public_path($target) . '.' . getmypid() . '.tmp';
            $saved = imagewebp($copy, $temporary, self::QUALITY);
            imagedestroy($copy);
            if (!$saved || !@filesize($temporary) || !@rename($temporary, public_path($target))) {
                @unlink($temporary);
                imagedestroy($image);

                return false;
            }
        }
        imagedestroy($image);

        return true;
    }

    private static function processQueue(): void
    {
        $lock = @fopen(storage_path('framework/cache/image-copies.lock'), 'c');
        if (!$lock || !flock($lock, LOCK_EX | LOCK_NB)) {
            return; // Another visit is already making copies.
        }

        try {
            $end = microtime(true) + self::TIME_BUDGET;
            foreach (array_keys(self::$queue) as $path) {
                if (microtime(true) >= $end) {
                    break;
                }
                self::generate((string) $path);
            }
        } catch (\Throwable $e) {
            report($e);
        } finally {
            self::$queue = [];
            self::$scheduled = false;
            flock($lock, LOCK_UN);
            fclose($lock);
        }
    }

    private static function info(string $url): ?array
    {
        static $cache = [];

        $host = parse_url($url, PHP_URL_HOST);
        if ($host && $host !== parse_url(asset(''), PHP_URL_HOST)) {
            return null;
        }

        $path = ltrim(rawurldecode((string) parse_url($url, PHP_URL_PATH)), '/');
        if (
            !preg_match('#^(storage|uploads)/.+\.(jpe?g|jfif|png|webp)$#i', $path)
            || Str::contains($path, '..')
            || Str::startsWith($path, self::DIR . '/')
            || !function_exists('imagewebp')
        ) {
            return null;
        }

        $file = public_path($path);
        $modified = @filemtime($file);
        if (!$modified) {
            return null;
        }
        if (array_key_exists($path . $modified, $cache)) {
            return $cache[$path . $modified];
        }

        $prefix = (Str::limit(Str::slug(pathinfo($path, PATHINFO_FILENAME)), 80, '') ?: 'image') . '-' . substr(md5($path), 0, 6) . '-';
        $name = $prefix . substr(md5($modified . '|' . @filesize($file)), 0, 6);
        $skip = self::DIR . '/' . $name . '.skip';
        $size = is_file(public_path($skip)) ? false : @getimagesize($file);
        if (!$size || $size[0] < 1 || $size[1] < 1 || $size[0] * $size[1] > self::MAX_PIXELS || $size[0] <= self::WIDTHS[0]) {
            return $cache[$path . $modified] = null;
        }

        $variants = [];
        foreach (self::WIDTHS as $width) {
            $width = min($width, $size[0]);
            $variants[$width] = self::DIR . '/' . $name . '-' . $width . '.webp';
        }

        return $cache[$path . $modified] = [
            'path' => $path,
            'width' => $size[0],
            'height' => $size[1],
            'prefix' => $prefix,
            'name' => $name,
            'skip' => $skip,
            'variants' => $variants,
            'done' => end($variants),
        ];
    }

    /** The GD image, or null when it can't be resized faithfully. */
    private static function open(string $file)
    {
        $type = @getimagesize($file)[2] ?? null;

        // A photo that relies on its rotation flag would come out sideways.
        if ($type === IMAGETYPE_JPEG && function_exists('exif_read_data')) {
            $orientation = (int) ((@exif_read_data($file) ?: [])['Orientation'] ?? 1);
            if ($orientation > 1) {
                return null;
            }
        }

        $image = @imagecreatefromstring((string) @file_get_contents($file));
        if (!$image) {
            return null;
        }
        if (!imageistruecolor($image)) {
            imagepalettetotruecolor($image);
        }

        return $image;
    }
}
