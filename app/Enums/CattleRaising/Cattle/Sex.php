<?php

namespace App\Enums\CattleRaising\Cattle;

enum Sex: string
{
    case FEMALE = 'female';
    case MALE   = 'male';

    public static function options(): array
    {
        return [
            self::FEMALE->value => 'Hembra',
            self::MALE->value   => 'Macho',
        ];
    }

    public function label(): string
    {
        return self::options()[$this->value];
    }

    public static function getDefault(): Sex
    {
        return self::FEMALE;
    }
}
