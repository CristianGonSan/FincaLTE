<?php

namespace App\Enums\CattleRaising\Cattle;

enum LifecycleStatus: string
{
    case ACTIVE      = 'active';
    case INACTIVE    = 'inactive';
    case SOLD        = 'sold';
    case DEAD        = 'dead';
    case SLAUGHTERED = 'slaughtered';

    public static function options(): array
    {
        return [
            self::ACTIVE->value      => 'Activo',
            self::INACTIVE->value    => 'Inactivo',
            self::SOLD->value        => 'Vendido',
            self::DEAD->value        => 'Muerto',
            self::SLAUGHTERED->value => 'Sacrificado',
        ];
    }

    public function label(): string
    {
        return self::options()[$this->value];
    }

    public static function getDefault(): LifecycleStatus
    {
        return self::ACTIVE;
    }
}
