<?php

namespace App\Support;

class OpeningHours
{
    public static function label(?string $hours): string
    {
        $days = [
            'Mo' => 'Monday', 'Tu' => 'Tuesday', 'We' => 'Wednesday',
            'Th' => 'Thursday', 'Fr' => 'Friday', 'Sa' => 'Saturday', 'Su' => 'Sunday',
        ];
        $ranges = preg_split('/\R/u', trim($hours ?? ''), -1, PREG_SPLIT_NO_EMPTY);
        $labels = [];

        foreach ($ranges as $range) {
            if (!preg_match('/^(Mo|Tu|We|Th|Fr|Sa|Su)(?:-(Mo|Tu|We|Th|Fr|Sa|Su))?\s+((?:[01]\d|2[0-3]):[0-5]\d)-((?:[01]\d|2[0-3]):[0-5]\d)$/', trim($range), $match)) {
                $labels[] = trim($range);
                continue;
            }

            $dayLabel = $days[$match[1]];
            if ($match[2] !== '') {
                $dayLabel .= ' - ' . $days[$match[2]];
            }
            $labels[] = $dayLabel . ', ' . self::timeLabel($match[3]) . ' - ' . self::timeLabel($match[4]);
        }

        return implode(' / ', $labels);
    }

    private static function timeLabel(string $time): string
    {
        return \DateTimeImmutable::createFromFormat('!H:i', $time)->format(substr($time, -2) === '00' ? 'g A' : 'g:i A');
    }
}
