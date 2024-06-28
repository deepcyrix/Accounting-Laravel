<?php

namespace App\Utils;

use Random\Randomizer;

class FakerNumberDivisibleBy
{
    protected function generateRangedArray($min, $max, $divisibleBy): array
    {
        return range($min, $max, $divisibleBy);
    }

    public function numberDivisibleBy($min, $max, $divisibleBy): int|float
    {
        $generatedArray = $this->generateRangedArray($min, $max, $divisibleBy);
        $key = (new Randomizer())->pickArrayKeys($generatedArray, 1);

        return $generatedArray[$key[0]];
    }

    public function numberDivisibleBy100($min = 100, $max = 100_000)
    {
        return $this->numberDivisibleBy($min, $max, 100);
    }

    public function numberDivisibleBy1000($min = 1000, $max = 1_000_000)
    {
        return $this->numberDivisibleBy($min, $max, 1000);
    }
}
