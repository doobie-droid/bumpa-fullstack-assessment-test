<?php

namespace App\Enums;

trait BaseEnum
{
    public static function values(): array
    {
        return array_map(fn($case) => $case->value, self::cases());
    }

    public static function names(): array
    {
        return array_map(fn($case) => $case->name, self::cases());
    }

    public static function random(): self
    {
        return collect(self::cases())->random();
    }
}
