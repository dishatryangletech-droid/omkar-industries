<?php

namespace App\Support;

class MathCaptcha
{
    /**
     * Generate a new math CAPTCHA question and store the answer in session.
     */
    public static function generate(string $key = 'default'): array
    {
        $a = random_int(2, 15);
        $b = random_int(1, 15);
        $question = "What is {$a} + {$b}?";

        session(["math_captcha_{$key}" => (string) ($a + $b)]);

        return [
            'a' => $a,
            'b' => $b,
            'question' => $question,
        ];
    }

    /**
     * Get the current question or generate one if missing.
     */
    public static function getQuestion(string $key = 'default'): string
    {
        return self::generate($key)['question'];
    }

    /**
     * Verify the user's answer and consume the session challenge.
     */
    public static function verify(string $key, mixed $answer): bool
    {
        $sessionKey = "math_captcha_{$key}";
        $expected = session($sessionKey);
        session()->forget($sessionKey);

        if ($expected === null || $answer === null || $answer === '') {
            return false;
        }

        return hash_equals((string) $expected, trim((string) $answer));
    }
}
