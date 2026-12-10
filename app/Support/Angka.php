<?php

namespace App\Support;

class Angka
{
    /** 950 -> "950", 23500 -> "23,5k", 1200000 -> "1,2jt" */
    public static function ringkas(int $n): string
    {
        if ($n < 1000) {
            return (string) $n;
        }

        [$nilai, $satuan] = $n < 1000000 ? [$n / 1000, 'k'] : [$n / 1000000, 'jt'];

        return rtrim(rtrim(number_format(round($nilai, 1), 1, ',', ''), '0'), ',').$satuan;
    }
}
