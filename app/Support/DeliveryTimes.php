<?php

namespace App\Support;

class DeliveryTimes
{
    public const SUMMARY = 'Super Rush: 4-6 business days; Rush: 6-7 business days; Standard: 8-12 business days; Economy: 22-26 business days';

    private const RANGES = ['super rush' => '4-6', 'rush' => '6-7', 'standard' => '8-12', 'economy' => '22-26'];

    public static function updateCopy(string $value, bool $specification = false): string
    {
        $range = '\d+\h*(?:-|–|—|&ndash;|to)\h*\d+';
        $days = '(?:\h+(?:business|working|calendar))?\h+days?';
        if ($specification && preg_match("~^\h*{$range}{$days}(?:\h*\(standard\b([^)]*)\))?[.!]?\h*$~iu", $value, $match)) {
            $qualifier = trim($match[1] ?? '', ' ;,:');
            $note = $qualifier === '' ? '' : ' (' . $qualifier . ')';
            return self::SUMMARY . $note;
        }

        $value = preg_replace("~(\b(?:turnaround|delivery|shipping|production)(?:\h+time)?(?:\h+(?:takes?|is|of|within|in|typically|usually))*[\h:]+)$range($days)~iu", '${1}8-12$2', $value) ?? $value;

        $prefix = '(?:super[ -]rush|rush|standard|economy)';
        $bridge = '(?:(?:\h+(?:orders?|shipping|delivery|turnaround|production|service|takes?|at|is|in|within|typically|usually|time|of)))*[\h:(-]*';
        $value = preg_replace_callback("~\b($prefix)($bridge)$range($days)~iu", function ($m) {
            $tier = strtolower(str_replace('-', ' ', $m[1]));
            return $m[1] . $m[2] . self::RANGES[$tier] . $m[3];
        }, $value) ?? $value;

        return $value;
    }
}
