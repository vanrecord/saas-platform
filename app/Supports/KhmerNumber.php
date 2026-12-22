<?php

namespace App\Supports;

class KhmerNumber
{
    private const ONES = ['', 'មួយ', 'ពីរ', 'បី', 'បួន', 'ប្រាំ', 'ប្រាំមួយ', 'ប្រាំពីរ', 'ប្រាំបី', 'ប្រាំបួន'];

    private const TENS = ['', 'ដប់', 'ម្ភៃ', 'សាមសិប', 'សែសិប', 'ហាសិប', 'ហុកសិប', 'ចិតសិប', 'ប៉ែតសិប', 'កៅសិប'];

    private const UNITS = [1000000 => 'លាន', 100000 => 'សែន', 10000 => 'ម៉ឺន', 1000 => 'ពាន់', 100 => 'រយ'];

    public static function words(int $number): string
    {
        if ($number === 0) {
            return 'សូន្យ';
        }

        $text = '';
        foreach (self::UNITS as $value => $name) {
            if ($number >= $value) {
                $text .= self::words(intdiv($number, $value)) . $name;
                $number %= $value;
            }
        }

        return $text . self::TENS[intdiv($number, 10)] . self::ONES[$number % 10];
    }

    public static function dollars(float $amount): string
    {
        $cents = (int) round(abs($amount) * 100);
        $text = self::words(intdiv($cents, 100)) . 'ដុល្លារ';

        if ($cents % 100) {
            $text .= 'និង' . self::words($cents % 100) . 'សេន';
        }

        return $text;
    }
}
