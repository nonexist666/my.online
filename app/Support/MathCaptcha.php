<?php

namespace App\Support;

final class MathCaptcha
{
    /**
     * Make sure a challenge exists for this invitation page and return its question text.
     */
    public static function ensure(int $invitationId): string
    {
        $existing = session()->get(self::questionKey($invitationId));

        if (is_string($existing) && session()->has(self::answerKey($invitationId))) {
            return $existing;
        }

        return self::issue($invitationId);
    }

    /**
     * Generate a new arithmetic challenge and store the answer in the session.
     */
    public static function issue(int $invitationId): string
    {
        $left = random_int(1, 9);
        $right = random_int(1, 9);
        $question = "{$left} + {$right} = ?";

        session()->put(self::questionKey($invitationId), $question);
        session()->put(self::answerKey($invitationId), $left + $right);

        return $question;
    }

    public static function verify(int $invitationId, mixed $input): bool
    {
        $expected = session()->get(self::answerKey($invitationId));

        if ($expected === null || ! is_numeric($input)) {
            return false;
        }

        return (int) $input === (int) $expected;
    }

    public static function forget(int $invitationId): void
    {
        session()->forget([
            self::questionKey($invitationId),
            self::answerKey($invitationId),
        ]);
    }

    public static function answerKey(int $invitationId): string
    {
        return "math_captcha.answer.{$invitationId}";
    }

    public static function questionKey(int $invitationId): string
    {
        return "math_captcha.question.{$invitationId}";
    }
}
