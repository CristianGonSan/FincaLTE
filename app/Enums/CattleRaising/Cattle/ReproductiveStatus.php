<?php

namespace App\Enums\CattleRaising\Cattle;

enum ReproductiveStatus: string
{
    case EMPTY          = 'empty';
    case INSEMINATED    = 'inseminated';
    case PREGNANT       = 'pregnant';

    public static function options(): array
    {
        return [
            self::EMPTY->value          => 'Vacía',
            self::INSEMINATED->value    => 'Inseminada',
            self::PREGNANT->value       => 'Preñada',
        ];
    }

    public function label(): string
    {
        return self::options()[$this->value];
    }

    public static function getDefault(): ReproductiveStatus
    {
        return self::EMPTY;
    }
}
