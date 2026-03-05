<?php

namespace App\Enums\CattleRaising\Cattle;

enum Purpose: string
{
    case MILK = 'milk';
    case MEAT = 'meat';
    case DUAL = 'dual';

    public static function options(): array
    {
        return [
            self::MILK->value => 'Leche',
            self::MEAT->value => 'Carne',
            self::DUAL->value => 'Doble propósito',
        ];
    }

    public function label(): string
    {
        return self::options()[$this->value];
    }

    public static function getDefault(): Purpose
    {
        return self::MILK;
    }
}
