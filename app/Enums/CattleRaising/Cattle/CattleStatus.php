<?php

namespace App\Enums\CattleRaising\Cattle;

enum CattleStatus: string
{
    // Estados generales de gestión
    case AVAILABLE    = 'available';

        // Estados de venta
    case SOLD         = 'sold';          // Vendido

        // Estados de finalización de vida
    case SLAUGHTERED  = 'slaughtered';   // Sacrificado
    case LOSS         = 'loss';


    public static function options(): array
    {
        return [
            self::AVAILABLE->value    => 'Disponible',
            self::SOLD->value         => 'Vendido',
            self::SLAUGHTERED->value  => 'Sacrificado',
            self::LOSS->value         => 'Pérdida'
        ];
    }

    public function label(): string
    {
        return self::options()[$this->value];
    }

    public static function getDefault(): CattleStatus
    {
        return self::AVAILABLE;
    }

    public function isFinal(): bool
    {
        return match ($this) {
            self::SOLD, self::SLAUGHTERED, self::LOSS => true,
            default => false,
        };
    }
}
