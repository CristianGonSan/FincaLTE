<?php

namespace App\Enums\CattleRaising\Cattle;

use Carbon\Carbon;

enum ZootechnicalCategory: string
{
    case CALF    = 'calf';
    case HEIFER  = 'heifer';
    case COW     = 'cow';
    case BULL    = 'bull';
    case STEER   = 'steer';

    public static function options(): array
    {
        return [
            self::CALF->value   => 'Ternero',
            self::HEIFER->value => 'Novilla',
            self::COW->value    => 'Vaca',
            self::BULL->value   => 'Toro',
            self::STEER->value  => 'Buey'
        ];
    }

    public function label(): string
    {
        return self::options()[$this->value];
    }

    public static function fromBirthDateAndSex(Carbon $birthDate, Sex $sex): self
    {
        $ageInYears = $birthDate->diffInYears(Carbon::now());

        if ($ageInYears < 1) {
            return self::CALF;
        }

        if ($sex === Sex::FEMALE) {
            return $ageInYears < 2 ? self::HEIFER : self::COW;
        }

        return self::BULL;
    }

    public static function getDefault(): ZootechnicalCategory
    {
        return self::CALF;
    }
}
