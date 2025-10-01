<?php

namespace App\Services;

class PasswordVerifyService
{
    const int LOWER_COUNT = 26;
    const int UPPER_COUNT = 26;
    const int DIGITS_COUNT = 10;
    const int SPECIAL_COUNT = 26;

    public function checkEntropy(string $password): float
    {
        $hasLower = preg_match('/[a-z]/', $password);
        $hasUpper = preg_match('/[A-Z]/', $password);
        $hasDigits = preg_match('/\d/', $password);
        $hasSpecial = preg_match('/[^a-zA-Z\d]/', $password);

        $allCount = 0;

        if ($hasLower) {
            $allCount += self::LOWER_COUNT;
        }

        if ($hasUpper) {
            $allCount += self::UPPER_COUNT;
        }

        if ($hasDigits) {
            $allCount += self::DIGITS_COUNT;
        }

        if ($hasSpecial) {
            $allCount += self::SPECIAL_COUNT;
        }

        if ($allCount === 0) {
            return 0.0;
        }

        $entropy = strlen($password) * log($allCount, 2);
        return $entropy;
    }

}