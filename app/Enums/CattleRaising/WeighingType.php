<?php

namespace App\Enums\CattleRaising;

enum WeighingType: string
{
    case CONTROL = 'control';
    case BIRTH = 'birth';
    case WEANING = 'weaning';

    public static function options(): array
    {
        return [
            self::CONTROL->value    => 'Control',
            self::BIRTH->value      => 'Nacimiento',
            self::WEANING->value    => 'Destete'
        ];
    }

    public function label(): string
    {
        return self::options()[$this->value];
    }
}
