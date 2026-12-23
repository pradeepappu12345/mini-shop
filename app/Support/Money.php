<?php

namespace App\Support;

class Money
{
    public static function format(int $paise): string
    {
        return '₹'.number_format($paise / 100, 2);
    }
}
