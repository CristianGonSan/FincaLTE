<?php

namespace App\Enums\CattleRaising\Cattle;

enum HealthStatus: string
{
    case HEALTHY    = 'healthy';
    case SICK       = 'sick';
    case INJURED    = 'injured';

    public static function options(): array
    {
        return [
            self::HEALTHY->value   => 'Saludable',
            self::SICK->value      => 'Enfermo',
            self::INJURED->value   => 'Herido'
        ];
    }

    public  static function valueToLabel(string $value): string
    {
        return self::options()[$value];
    }

    public function label(): string
    {
        return self::options()[$this->value];
    }

    public static function getDefault(): HealthStatus
    {
        return self::HEALTHY;
    }
}
