<?php

namespace App\DTO;

final readonly class FormData
{
     public int $length;
     public bool $bigLetters;
     public bool $numbers;
     public bool $specialCharacters;

     public function __construct(int $length, bool $bigLetters, bool $numbers, bool $special_characters)
     {
         $this->length = $length;
         $this->bigLetters = $bigLetters;
         $this->numbers = $numbers;
         $this->specialCharacters = $special_characters;

     }

    public static function fromArray(array $data): self
    {
        return new self(
            (int)($data['length'] ?? 8),
            isset($data['big_letters']),
            isset($data['numbers']),
            isset($data['special_characters'])
        );
    }

}