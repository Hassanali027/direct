<?php

namespace App\Support;

class SocialProfiles
{
    public static function fromSettings(array $settings): array
    {
        $ordered = [];
        foreach (['facebook', 'instagram', 'pinterest', 'youtube', 'tiktok'] as $platform) {
            $ordered[] = $settings['social_' . $platform] ?? '';
        }
        foreach ($settings as $key => $value) {
            if (strpos($key, 'social_') === 0 && is_string($value)) {
                $ordered[] = $value;
            }
        }
        $profiles = $ordered;
        $profiles = array_map(fn ($value) => is_string($value) ? trim($value) : '', $profiles);

        return array_values(array_unique(array_filter($profiles, fn ($url) =>
            filter_var($url, FILTER_VALIDATE_URL) && in_array(parse_url($url, PHP_URL_SCHEME), ['https', 'http'], true)
        )));
    }
}
