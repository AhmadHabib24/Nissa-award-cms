<?php

namespace App\Support;

class VoteCaptcha
{
    public const SESSION_KEY = 'vote_captcha_answer';

    /**
     * @return array{question: string, a: int, b: int}
     */
    public static function refresh(): array
    {
        $a = random_int(2, 12);
        $b = random_int(2, 12);
        session([self::SESSION_KEY => $a + $b]);

        return [
            'question' => "{$a} + {$b}",
            'a' => $a,
            'b' => $b,
        ];
    }

    public static function validate(?string $answer): bool
    {
        $expected = session(self::SESSION_KEY);

        if ($expected === null) {
            return false;
        }

        return (int) $answer === (int) $expected;
    }

    public static function forget(): void
    {
        session()->forget(self::SESSION_KEY);
    }
}