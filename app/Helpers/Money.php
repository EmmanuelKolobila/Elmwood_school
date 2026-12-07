<?php
/**
 * Exact Decimal Currency Helper (Ghana Cedis - GHS / GH₵)
 * Uses BCMath / integer minor units to prevent floating-point inaccuracies
 * Elmwood International School
 */

declare(strict_types=1);

namespace App\Helpers;

class Money
{
    public const SCALE = 2;
    public const CURRENCY_CODE = 'GHS';
    public const CURRENCY_SYMBOL = 'GH₵';

    /**
     * Normalize any numeric string/int/float into a fixed 2-decimal string
     */
    public static function normalize(string|int|float|null $amount): string
    {
        if ($amount === null || $amount === '') {
            return '0.00';
        }
        $clean = str_replace([',', ' '], '', trim((string)$amount));
        if (!is_numeric($clean)) {
            return '0.00';
        }
        if (function_exists('bcadd')) {
            return bcadd($clean, '0', self::SCALE);
        }
        return number_format((float)$clean, self::SCALE, '.', '');
    }

    public static function add(string|int|float $a, string|int|float $b): string
    {
        $na = self::normalize($a);
        $nb = self::normalize($b);
        return function_exists('bcadd')
            ? bcadd($na, $nb, self::SCALE)
            : self::fromMinorUnits(self::toMinorUnits($na) + self::toMinorUnits($nb));
    }

    public static function sub(string|int|float $a, string|int|float $b): string
    {
        $na = self::normalize($a);
        $nb = self::normalize($b);
        return function_exists('bcsub')
            ? bcsub($na, $nb, self::SCALE)
            : self::fromMinorUnits(self::toMinorUnits($na) - self::toMinorUnits($nb));
    }

    public static function maxZero(string|int|float $a): string
    {
        $na = self::normalize($a);
        return self::compare($na, '0.00') < 0 ? '0.00' : $na;
    }

    public static function compare(string|int|float $a, string|int|float $b): int
    {
        $na = self::normalize($a);
        $nb = self::normalize($b);
        if (function_exists('bccomp')) {
            return bccomp($na, $nb, self::SCALE);
        }
        return self::toMinorUnits($na) <=> self::toMinorUnits($nb);
    }

    /**
     * Convert GHS amount string to Pesewas (integer minor units) for Paystack
     */
    public static function toMinorUnits(string|int|float $amount): int
    {
        $na = self::normalize($amount);
        if (function_exists('bcmul')) {
            return (int)bcmul($na, '100', 0);
        }
        [$whole, $frac] = array_pad(explode('.', $na), 2, '00');
        $neg = str_starts_with($whole, '-');
        $absWhole = ltrim($whole, '-');
        $pesewas = ((int)$absWhole * 100) + (int)substr(str_pad($frac, 2, '0'), 0, 2);
        return $neg ? -$pesewas : $pesewas;
    }

    /**
     * Convert Pesewas (integer minor units) back to GHS 2-decimal string
     */
    public static function fromMinorUnits(int $minorUnits): string
    {
        if (function_exists('bcdiv')) {
            return bcdiv((string)$minorUnits, '100', self::SCALE);
        }
        $neg = $minorUnits < 0 ? '-' : '';
        $abs = abs($minorUnits);
        $whole = intdiv($abs, 100);
        $rem = $abs % 100;
        return sprintf('%s%d.%02d', $neg, $whole, $rem);
    }

    /**
     * Format currency for display (e.g. GH₵2,500.00)
     */
    public static function format(string|int|float|null $amount, bool $withDecimals = true): string
    {
        $na = self::normalize($amount);
        $decimals = $withDecimals ? 2 : 0;
        return self::CURRENCY_SYMBOL . number_format((float)$na, $decimals, '.', ',');
    }

    /**
     * Calculate percentage safely
     */
    public static function percentage(string|int|float $part, string|int|float $total): float
    {
        $nt = self::normalize($total);
        if (self::compare($nt, '0.00') <= 0) {
            return 0.0;
        }
        $np = self::normalize($part);
        if (function_exists('bcdiv') && function_exists('bcmul')) {
            $ratio = bcdiv(bcmul($np, '100', 4), $nt, 2);
            return (float)$ratio;
        }
        return round((self::toMinorUnits($np) / self::toMinorUnits($nt)) * 100, 1);
    }
}
