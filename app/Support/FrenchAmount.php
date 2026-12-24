<?php

namespace App\Support;

class FrenchAmount
{
    private const SMALL = ['zéro', 'un', 'deux', 'trois', 'quatre', 'cinq', 'six', 'sept', 'huit', 'neuf', 'dix', 'onze', 'douze', 'treize', 'quatorze', 'quinze', 'seize'];

    public static function mad(int $cents): string
    {
        $whole = intdiv(abs($cents), 100);
        $fraction = abs($cents) % 100;
        $words = ($cents < 0 ? 'moins ' : '').self::number($whole);
        $words .= ($whole > 0 && $whole % 1000000 === 0 ? ' de ' : ' ').($whole > 1 ? 'dirhams' : 'dirham');
        if ($fraction) {
            $words .= ' et '.self::number($fraction).' centime'.($fraction > 1 ? 's' : '');
        }

        return ucfirst($words);
    }

    private static function number(int $n): string
    {
        foreach ([1000000000000 => 'billion', 1000000000 => 'milliard', 1000000 => 'million', 1000 => 'mille', 100 => 'cent'] as $unit => $name) {
            if ($n < $unit) {
                continue;
            }
            $quantity = intdiv($n, $unit);
            $rest = $n % $unit;
            $prefix = $quantity === 1 && $unit <= 1000 ? '' : self::number($quantity);
            if ($unit === 1000) {
                $prefix = preg_replace('/(cent|vingt)s$/u', '$1', $prefix);
            }
            $plural = $quantity > 1 && ($unit > 1000 || ($unit === 100 && ! $rest));

            return trim($prefix.' '.$name.($plural ? 's' : '').($rest ? ' '.self::number($rest) : ''));
        }
        if ($n < 17) {
            return self::SMALL[$n];
        }
        if ($n < 20) {
            return 'dix-'.self::SMALL[$n - 10];
        }
        if ($n >= 80) {
            return $n === 80 ? 'quatre-vingts' : 'quatre-vingt-'.self::number($n - 80);
        }
        $tens = min(6, intdiv($n, 10));
        $rest = $n - 10 * $tens;

        return [2 => 'vingt', 3 => 'trente', 4 => 'quarante', 5 => 'cinquante', 6 => 'soixante'][$tens].($rest ? (in_array($rest, [1, 11]) ? ' et ' : '-').self::number($rest) : '');
    }
}
