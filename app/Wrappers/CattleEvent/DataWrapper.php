<?php

namespace App\Wrappers\CattleEvent;

use App\Enums\CattleRaising\Cattle\ConceptionMethod;
use App\Enums\CattleRaising\Cattle\HealthStatus;
use App\Enums\CattleRaising\Cattle\HornsStatus;
use App\Enums\CattleRaising\Cattle\LifecycleStatus;
use App\Enums\CattleRaising\Cattle\Purpose;
use App\Enums\CattleRaising\Cattle\ReproductiveStatus;
use App\Enums\CattleRaising\Cattle\Sex;
use App\Enums\CattleRaising\Cattle\ZootechnicalCategory;
use App\Enums\CattleRaising\CattleEventType;
use Carbon\Exceptions\InvalidFormatException;
use Illuminate\Support\Arr;
use Illuminate\Support\Carbon;

class DataWrapper
{
    private CattleEventType $cattleEventType;
    private array $data;

    public function __construct(array $data, CattleEventType $cattleEventType)
    {
        $this->data = $data;
        $this->cattleEventType = $cattleEventType;
    }

    public function isEmpty(): bool
    {
        return empty($this->data);
    }

    public function getData(): array
    {
        return $this->data;
    }

    public function getEventType(): CattleEventType
    {
        return $this->cattleEventType;
    }

    public function getValue(string $key, mixed $default = null): mixed
    {
        return Arr::get($this->data, $key, $default);
    }

    public function setValue(string $key, mixed $value): void
    {
        Arr::set($this->data, $key, $value);
    }

    public function getEnum(string $key): mixed
    {
        $enumValue = $this->getValue($key);

        if ($enumValue === null) {
            return null;
        }

        $enumMap = [
            'sex'                   => Sex::class,
            'lifecycle_status'      => LifecycleStatus::class,
            'reproductive_status'   => ReproductiveStatus::class,
            'health_status'         => HealthStatus::class,
            'zootechnical_category' => ZootechnicalCategory::class,
            'horns_status'          => HornsStatus::class,
            'conception_method'     => ConceptionMethod::class,
            'purpose'               => Purpose::class,
        ];

        if (!array_key_exists($key, $enumMap)) {
            return null;
        }

        $enumClass = $enumMap[$key];
        return $enumClass::from($enumValue);
    }

    public function getDate(string $key): ?Carbon
    {
        $value = $this->getValue($key);

        if ($value == null) {
            return null;
        }

        try {
            return Carbon::parse($value);
        } catch (InvalidFormatException $e) {
            return null;
        }
    }

    public function getDateFormated(string $key, string $format): ?string
    {
        try {
            $date = $this->getDate($key);
            return $date?->format($format);
        } catch (\Exception $e) {
            return null;
        }
    }

    public function getBool(string $key): bool
    {
        return (bool) $this->getValue($key);
    }

    public function getNumberFormated(
        string $key,
        int $decimals = 0,
        ?string $decimal_separator = '.',
        ?string $thousands_separator = ','
    ): string {
        $num = $this->getValue($key);
        if (is_scalar($num) && is_numeric($num)) {
            return number_format(
                $num,
                $decimals,
                $decimal_separator,
                $thousands_separator
            );
        }
        return 'NaN';
    }

    public function isNumeric(string $key): bool
    {
        $num = $this->getValue($key);
        return is_scalar($num) && is_numeric($num);
    }
}
