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

    /**
     * Normalize meta description length so it stays within SEO bounds (neither too short nor too long).
     */
    public static function description(?string $raw, string $fallback = '', int $minLength = 110, int $maxLength = 155): string
    {
        $clean = self::cleanText($raw);
        $cleanFallback = self::cleanText($fallback);

        if ($clean === '' || $clean === '-') {
            $result = $cleanFallback;
        } elseif ($minLength > 0 && mb_strlen($clean) < $minLength && $cleanFallback !== '') {
            $suffix = preg_match('/[.!?]$/u', $clean) ? '' : '.';
            $result = str_contains($clean, $cleanFallback) ? $clean : $clean.$suffix.' '.$cleanFallback;
        } else {
            $result = $clean;
        }

        return self::truncateAtWordBoundary($result, $maxLength);
    }

    private static function cleanText(?string $text): string
    {
        $stripped = html_entity_decode(strip_tags((string) $text), ENT_QUOTES | ENT_HTML5, 'UTF-8');

        return trim((string) preg_replace('/\s+/u', ' ', $stripped));
    }

    private static function truncateAtWordBoundary(string $text, int $maxLength): string
    {
        if ($maxLength <= 0 || mb_strlen($text) <= $maxLength) {
            return $text;
        }

        $limit = max(1, $maxLength - 3);
        $sliced = mb_substr($text, 0, $limit);
        $lastSpace = mb_strrpos($sliced, ' ');

        if ($lastSpace !== false && $lastSpace >= (int) floor($limit * 0.6)) {
            $sliced = mb_substr($sliced, 0, $lastSpace);
        }

        $sliced = rtrim($sliced, " \t\n\r\0\x0B,;:-–—");

        return $sliced.'...';
    }
}
