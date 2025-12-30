<?php

namespace App\Helpers;

use NumberFormatter;
use Carbon\Carbon;


class Util
{
    /**
     * Format tanggal ke format Indonesia
     *
     * Util::formatDate('2023-12-31') => 31 Desember 2023
     */
    public static function formatDate($date): string
    {
        if (!$date) {
            return '';
        }

        // set to Indonesian locale
        $dt = Carbon::parse($date)->locale('id');
        return $dt->translatedFormat('d F Y');
    }

    /**
     * Format angka ke format Rupiah
     *
     * Util::formatRupiah(1500000) => Rp 1.500.000
     */
    public static function formatRupiah($amount, int $decimals = 0, bool $withSymbol = true): string
    {
        if ($amount === null || $amount === '') {
            return $withSymbol ? 'Rp 0' : '0';
        }

        $formatter = new NumberFormatter('id_ID', NumberFormatter::DECIMAL);
        $formatter->setAttribute(NumberFormatter::FRACTION_DIGITS, $decimals);

        $formatted = $formatter->format($amount);

        return $withSymbol
            ? 'Rp ' . $formatted
            : $formatted;
    }
}
