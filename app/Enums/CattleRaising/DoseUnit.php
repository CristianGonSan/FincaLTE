<?php

namespace App\Enums\CattleRaising;

enum DoseUnit: string
{
    case MILLIGRAM  = 'mg';
    case GRAM       = 'g';
    case MICROGRAM  = 'mcg';
    case MILLILITER = 'ml';
    case LITER      = 'l';
    case UNIT       = 'unit';
    case TABLET     = 'tablet';
    case CAPSULE    = 'capsule';
    case DROP       = 'drop';
    case PUFF       = 'puff';
    case TEASPOON   = 'tsp';
    case TABLESPOON = 'tbsp';

    public static function options(): array
    {
        return [
            self::MILLIGRAM->value  => 'Miligramo (mg)',
            self::GRAM->value       => 'Gramo (g)',
            self::MICROGRAM->value  => 'Microgramo (mcg)',
            self::MILLILITER->value => 'Mililitro (ml)',
            self::LITER->value      => 'Litro (l)',
            self::UNIT->value       => 'Unidad',
            self::TABLET->value     => 'Tableta',
            self::CAPSULE->value    => 'Cápsula',
            self::DROP->value       => 'Gota',
            self::PUFF->value       => 'Pulverización',
            self::TEASPOON->value   => 'Cucharadita (tsp)',
            self::TABLESPOON->value => 'Cucharada (tbsp)',
        ];
    }

    public function label(): string
    {
        return self::options()[$this->value];
    }
}
