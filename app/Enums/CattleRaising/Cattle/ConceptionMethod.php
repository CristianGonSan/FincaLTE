<?php

namespace App\Enums\CattleRaising\Cattle;

enum ConceptionMethod: string
{
    case NATURAL            = 'natural';
    case ARTIFICIAL         = 'artificial';
    case EMBRYO_TRANSFER    = 'embryo_transfer';
    case OTHER              = 'other';

    public static function options(): array
    {
        return [
            self::NATURAL->value           => 'Natural',
            self::ARTIFICIAL->value        => 'Artificial',
            self::EMBRYO_TRANSFER->value   => 'Transferencia de embriones',
            self::OTHER->value             => 'Otro'
        ];
    }

    public function label(): string
    {
        return self::options()[$this->value];
    }

    public static function getDefault(): ConceptionMethod
    {
        return self::NATURAL;
    }
}
