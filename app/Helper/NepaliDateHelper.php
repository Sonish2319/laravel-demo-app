<?php

namespace App\Helper;

class NepaliDateHelper
{
    public static array $bsMonths = [
        2081 => [31, 31, 32, 31, 31, 30, 30, 29, 30, 29, 30, 30],
        2082 => [31, 31, 32, 31, 31, 31, 30, 29, 30, 29, 30, 30],
    ];

    public static function getDaysInMonth(int $year, int $month): int
    {
        return self::$bsMonths[$year][$month - 1] ?? 30;
    }

    public static function isValidBsDate(string $bsDate): bool
    {
        if (!preg_match('/^20\d{2}-\d{2}-\d{2}$/', $bsDate)) {
            return false;
        }

        [$year, $month, $day] = array_map('intval', explode('-', $bsDate));

        if ($month < 1 || $month > 12) return false;

        $maxDays = self::getDaysInMonth($year, $month);
        return $day >= 1 && $day <= $maxDays;
    }
}
