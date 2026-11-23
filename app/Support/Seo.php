<?php

namespace App\Support;

class Seo
{
    public const BRAND = 'Look at History';

    /**
     * Format page title: prevent duplicate brand suffix and keep length within recommended limit (<= 60 chars).
     */
    public static function title(?string $title): string
    {
        $raw = trim((string) $title);

        if ($raw === '') {
            return self::BRAND;
        }

        // Clean any repeated trailing brand suffixes (e.g. "Title | Look at History | Look at History")
        $brandPattern = '/\s*\|\s*'.preg_quote(self::BRAND, '/').'$/i';
        while (preg_match($brandPattern, $raw)) {
            $raw = trim((string) preg_replace($brandPattern, '', $raw));
        }

        if ($raw === '' || strcasecmp($raw, self::BRAND) === 0) {
            return self::BRAND;
        }

        $withBrand = $raw.' | '.self::BRAND;

        return mb_strlen($withBrand) <= 60 ? $withBrand : $raw;
    }
}
