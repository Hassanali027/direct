<?php

namespace App\Support;

class ManualSchema
{
    public static function parse($schema): ?array
    {
        if (is_array($schema)) {
            return $schema ?: null;
        }

        $schema = trim((string) $schema);
        if ($schema === '') {
            return null;
        }

        if (preg_match_all('~<script\b[^>]*\btype\s*=\s*(["\x27])application/ld\+json\1[^>]*>(.*?)</script\s*>~is', $schema, $scripts)) {
            $schema = implode("\n", $scripts[2]);
        }

        $decoded = json_decode($schema, true);
        if (is_array($decoded)) {
            return $decoded ?: null;
        }

        // Also accept consecutive JSON objects copied from a schema testing tool.
        $decoded = json_decode('[' . preg_replace('/}\s*{/', '},{', trim($schema)) . ']', true);

        return is_array($decoded) && $decoded !== [] ? $decoded : null;
    }
}
