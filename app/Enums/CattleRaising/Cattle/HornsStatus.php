<?php

namespace App\Enums\CattleRaising\Cattle;

enum HornsStatus: string
{
    case HORNED   = 'horned';
    case POLLED   = 'polled';
    case SCURRED  = 'scurred';
    case DEHORNED = 'dehorned';

    public static function options(): array
    {
        return [
            self::HORNED->value   => 'Con cuernos',
            self::POLLED->value   => 'Mocho (sin cuernos)',
            self::SCURRED->value  => 'Escurrido (cuernos sueltos)',
            self::DEHORNED->value => 'Desmochado',
        ];
    }

    public function label(): string
    {
        return self::options()[$this->value];
    }

    public static function getDefault(): HornsStatus
    {
        return self::HORNED;
    }
}
