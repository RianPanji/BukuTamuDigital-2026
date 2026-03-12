<?php

namespace App\Support;

class SimpleCaptcha
{
    public static function generate(): array
    {
        $a = rand(1, 9);
        $b = rand(1, 9);

        return [
            'question' => "{$a} + {$b} = ?",
            'answer'   => $a + $b,
        ];
    }
}
