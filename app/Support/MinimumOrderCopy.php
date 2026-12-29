<?php

namespace App\Support;

class MinimumOrderCopy
{
    private const GAP = '(?:[\h‐‑–—-]|&nbsp;|&#160;)+';
    private const TEXT_KEYS = [
        'name', 'headline', 'description', 'text', 'question', 'answer',
        'heading', 'title', 'keywords', 'caption', 'alt',
    ];

    public static function replace(string $value, string $field = ''): string
    {
        $gap = self::GAP;
        $order = "(?:MOQ|order{$gap}minimums?|minimum(?:{$gap}orders?(?:{$gap}quantit(?:y|ies))?|{$gap}quantit(?:y|ies))?|minimums)";
        $noMinimum = "no{$gap}(?:set{$gap}|fixed{$gap})?{$order}(?:{$gap}requirements?)?(?:\h*\(MOQ\))?";

        if ($field === 'moq' && preg_match("~^\h*{$noMinimum}[.!]?\h*$~iu", $value)) {
            return '50 units';
        }

        $replacement = str_ends_with($field, 'meta_title') ? 'MOQ 50' : 'a 50-unit minimum order';
        $parts = preg_split('~(<!--.*?-->|<[^>]+>|https?://[^\s<>"\x27]+)~is', $value, -1, PREG_SPLIT_DELIM_CAPTURE);

        foreach ($parts as $index => $part) {
            if ($index % 2 !== 0) {
                continue;
            }

            $parts[$index] = preg_replace_callback(
                [
                    "~\b{$noMinimum}{$gap}policy\b~iu",
                    "~\bwithout{$gap}(?:an?{$gap})?{$order}(?:{$gap}(?:restrictions?|requirements?))?\b~iu",
                    "~\bthere{$gap}(?:is|are){$gap}{$noMinimum}(?![\p{L}\p{N}_])~iu",
                    "~\b(?:do(?:es)? not|don[’']t|doesn[’']t) require{$gap}(?:an?{$gap})?{$order}\b~iu",
                    "~\b{$noMinimum}(?![\p{L}\p{N}_])~iu",
                ],
                function ($match) use ($replacement) {
                    $original = $match[0];
                    if (preg_match('~^there\b~i', $original)) {
                        $updated = 'there is a 50-unit minimum order';
                    } elseif (preg_match('~^(?:do(?:es)? not|don[’\x27]t|doesn[’\x27]t)\b~iu', $original)) {
                        $updated = preg_match('~^(?:does not|doesn)~i', $original)
                            ? 'requires a 50-unit minimum order'
                            : 'require a 50-unit minimum order';
                    } elseif (preg_match('~^without\b~i', $original)) {
                        $updated = 'with a 50-unit minimum order';
                    } elseif (preg_match('~policy$~i', $original)) {
                        $updated = '50-unit minimum order';
                    } else {
                        $updated = $replacement;
                    }

                    return ctype_upper($original[0]) ? ucfirst($updated) : $updated;
                },
                $part
            ) ?? $part;
        }

        return implode('', $parts);
    }

    public static function json(string $value): string
    {
        if (preg_match('~^\s*<script\b~i', $value)) {
            return preg_replace_callback(
                '~(<script\b[^>]*>)(.*?)(</script\s*>)~is',
                fn ($part) => $part[1] . self::json($part[2]) . $part[3],
                $value
            ) ?? $value;
        }

        $decoded = json_decode($value);
        if (!is_array($decoded) && !is_object($decoded)) {
            return $value;
        }

        $rewritten = self::structured($decoded);

        return $rewritten == $decoded
            ? $value
            : (json_encode($rewritten, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?: $value);
    }

    public static function structured($value, string $key = '')
    {
        if (is_array($value)) {
            foreach ($value as $childKey => $child) {
                $value[$childKey] = self::structured($child, is_int($childKey) ? $key : $childKey);
            }
        } elseif (is_object($value)) {
            $value = clone $value;
            foreach (get_object_vars($value) as $childKey => $child) {
                $value->{$childKey} = self::structured($child, (string) $childKey);
            }
        } elseif (is_string($value) && in_array($key, self::TEXT_KEYS, true)) {
            $value = self::replace($value);
        }

        return $value;
    }
}
