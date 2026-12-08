<?php

namespace App\Services;

class TextHelper
{
    /**
     * Clean text from academic titles, punctuation, and normalize whitespace
     */
    public static function clean(string $str): string
    {
        $low = mb_strtolower(trim($str));
        // Remove academic titles
        $titles = [
            'dr.', 'ir.', 's.t.', 'm.t.', 's.pd.', 'm.pd.', 'm.kom.', 's.kom.',
            'm.si.', 's.si.', 'm.m.', 'mm', 's.e.', 'se', 's.h.', 'sh', 'ipm', 'ipp',
            'asean eng', 'iwe', 'chrm', 'cphr', 's.ag.', 'm.h.', 'mba', 'bba', 'm.ti', 'm.msi',
        ];
        foreach ($titles as $t) {
            $low = str_replace($t, '', $low);
        }

        // Remove non alphanumeric characters
        return preg_replace('/[^a-z0-9]/', '', $low) ?? '';
    }

    /**
     * Normalize time format (e.g., "08.00 - 09.40" or "08:00 s/d 09:40")
     */
    public static function parseTimeSlot(?string $raw): array
    {
        if (! $raw) {
            return ['start' => '', 'end' => ''];
        }
        $clean = str_ireplace('s/d', '-', trim($raw));
        $parts = explode('-', $clean);
        if (count($parts) < 2) {
            return ['start' => '', 'end' => ''];
        }

        $normalize = function ($t) {
            $t = trim(str_replace('.', ':', $t));
            if (preg_match('/^(\d{1,2}):(\d{2})$/', $t, $m)) {
                return str_pad($m[1], 2, '0', STR_PAD_LEFT).':'.$m[2];
            }

            return $t;
        };

        return [
            'start' => $normalize($parts[0]),
            'end' => $normalize($parts[1]),
        ];
    }

    /**
     * Convert Hari string to 1-7 (1=Senin ... 7=Minggu)
     */
    public static function getHariNumber(?string $hariStr): int
    {
        $h = mb_strtolower(trim($hariStr ?? ''));
        if (str_starts_with($h, 'sen')) {
            return 1;
        }
        if (str_starts_with($h, 'sel')) {
            return 2;
        }
        if (str_starts_with($h, 'rab')) {
            return 3;
        }
        if (str_starts_with($h, 'kam')) {
            return 4;
        }
        if (str_starts_with($h, 'jum')) {
            return 5;
        }
        if (str_starts_with($h, 'sab')) {
            return 6;
        }
        if (str_starts_with($h, 'min')) {
            return 7;
        }

        return 1;
    }
}
