<?php

namespace App\Services;

use App\DTO\FormData;

class PasswordMakerService
{
    const string LOWER = 'abcdefghijklmnopqrstuvwxyz';
    const string UPPER = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
    const string DIGITS = '0123456789';
    const string SPECIAL = '!@#$%^&*()-_=+[]{};:,.<>/?';

    public function make(FormData $formData): string
    {
        $groups = [];

        $groups[] = self::LOWER;

        if ($formData->bigLetters) {
            $groups[] = self::UPPER;
        }

        if ($formData->numbers) {
            $groups[] = self::DIGITS;
        }

        if ($formData->specialCharacters) {
            $groups[] = self::SPECIAL;
        }

        $evenGroupCount = ceil($formData->length / count($groups));

        $password = '';

        foreach ($groups as $group) {
            for ($i = 0; $i < $evenGroupCount; $i++) {
                $index = random_int(0, mb_strlen($group) - 1);
                $password .= $group[$index];
            }
        }
        $password = mb_substr(str_shuffle($password), 0, $formData->length);

        return $password;

    }

}