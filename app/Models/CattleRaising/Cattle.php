<?php

namespace App\Models\CattleRaising;


use App\Enums\CattleRaising\Cattle\{
    ConceptionMethod,
    HealthStatus,
    HornsStatus,
    LifecycleStatus,
    Purpose,
    ReproductiveStatus,
    Sex,
    ZootechnicalCategory
};
use App\Enums\CattleRaising\Cattle\CattleStatus;
use App\Enums\CattleRaising\CattleEventType;
use App\Models\CattleRaising\CattleEvent\CattleEvent;
use App\Traits\CattleRaising\CattleAge;
use App\Traits\Models\Disabled;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\Image\Enums\Fit;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;


/**
 *
 *
 * @property int $id
 * @property string|null $name
 * @property string|null $ear_tag
 * @property string|null $internal_tag
 * @property Sex $sex
 * @property \Illuminate\Support\Carbon|null $birth_date
 * @property numeric $current_weight
 * @property Purpose $purpose
 * @property \Illuminate\Support\Carbon|null $entry_date
 * @property string|null $notes
 * @property LifecycleStatus $lifecycle_status
 * @property ReproductiveStatus $reproductive_status
 * @property HealthStatus $health_status
 * @property ZootechnicalCategory $zootechnical_category
 * @property HornsStatus $horns_status
 * @property ConceptionMethod $conception_method
 * @property bool $on_farm
 * @property int|null $breed_id
 * @property int|null $father_id
 * @property int|null $mother_id
 * @property \Illuminate\Support\Carbon|null $disabled_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\CattleRaising\Breed|null $breed
 * @property-read \Illuminate\Database\Eloquent\Collection<int, Cattle> $childrenAsFather
 * @property-read int|null $children_as_father_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, Cattle> $childrenAsMother
 * @property-read int|null $children_as_mother_count
 * @property-read Cattle|null $father
 * @property-read \Spatie\MediaLibrary\MediaCollections\Models\Collections\MediaCollection<int, Media> $media
 * @property-read int|null $media_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\CattleRaising\Milking> $milkings
 * @property-read int|null $milkings_count
 * @property-read Cattle|null $mother
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\CattleRaising\Weighing> $weighings
 * @property-read int|null $weighings_count
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Cattle disabled()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Cattle enabled()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Cattle newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Cattle newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Cattle query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Cattle whereBirthDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Cattle whereBreedId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Cattle whereConceptionMethod($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Cattle whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Cattle whereCurrentWeight($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Cattle whereDisabledAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Cattle whereEarTag($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Cattle whereEntryDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Cattle whereFatherId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Cattle whereHealthStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Cattle whereHornStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Cattle whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Cattle whereInternalTag($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Cattle whereLifecycleStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Cattle whereMotherId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Cattle whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Cattle whereNotes($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Cattle whereOnFarm($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Cattle wherePurpose($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Cattle whereReproductiveStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Cattle whereSex($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Cattle whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Cattle whereZootechnicalCategory($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Cattle whereHornsStatus($value)
 * @property-read \Illuminate\Database\Eloquent\Collection<int, CattleEvent> $events
 * @property-read int|null $events_count
 * @property CattleStatus $cattle_status
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Cattle whereCattleStatus($value)
 * @mixin \Eloquent
 */
class Cattle extends Model implements HasMedia
{
    use Disabled;
    use InteractsWithMedia;
    use CattleAge;

    protected $table = 'cattle';

    protected $fillable = [
        'name',
        'ear_tag',
        'internal_tag',
        'sex',
        'birth_date',
        'current_weight',
        'purpose',
        'entry_date',
        'notes',
        'reproductive_status',
        'health_status',
        'zootechnical_category',
        'horns_status',
        'conception_method',
        'on_farm',
        'breed_id',
        'father_id',
        'mother_id',
        'disabled_at',
    ];

    protected $casts = [
        'birth_date'        => 'date',
        'entry_date'        => 'date',
        'disabled_at'       => 'timestamp',
        'current_weight'    => 'decimal:3',
        'on_farm'           => 'boolean',

        'sex'                   => Sex::class,
        'cattle_status'         => CattleStatus::class,
        'reproductive_status'   => ReproductiveStatus::class,
        'health_status'         => HealthStatus::class,
        'zootechnical_category' => ZootechnicalCategory::class,
        'horns_status'          => HornsStatus::class,
        'conception_method'     => ConceptionMethod::class,
        'purpose'               => Purpose::class
    ];

    // Relaciones
    public function breed(): BelongsTo
    {
        return $this->belongsTo(Breed::class);
    }

    public function father(): BelongsTo
    {
        return $this->belongsTo(Cattle::class, 'father_id');
    }

    public function mother(): BelongsTo
    {
        return $this->belongsTo(Cattle::class, 'mother_id');
    }

    public function childrenAsFather(): HasMany
    {
        return $this->hasMany(Cattle::class, 'father_id');
    }

    public function childrenAsMother(): HasMany
    {
        return $this->hasMany(Cattle::class, 'mother_id');
    }

    public function milkings(): HasMany
    {
        return $this->hasMany(Milking::class, 'cattle_id');
    }

    public function weighings(): HasMany
    {
        return $this->hasMany(Weighing::class, 'cattle_id');
    }

    public function events(): HasMany
    {
        return $this->hasMany(CattleEvent::class, 'cattle_id');
    }

    public function lastEvent(?CattleEventType $cattleEventType = null): CattleEvent|null
    {
        if ($cattleEventType == null) {
            return CattleEvent::whereCattleId($this->id)
                ->orderByDesc('event_date')
                ->first();
        }
        return CattleEvent::whereCattleId($this->id)
            ->whereEventType($cattleEventType)
            ->orderByDesc('event_date')
            ->first();
    }

    public function isMale(): bool
    {
        return $this->sex == Sex::MALE;
    }

    public function isFemale(): bool
    {
        return $this->sex == Sex::FEMALE;
    }

    public function identify(): string
    {
        $parts = ["id: {$this->id}"];

        if ($this->name) {
            $parts[] = "Nombre: {$this->name}";
        }
        if ($this->ear_tag) {
            $parts[] = "Arete: {$this->ear_tag}";
        }
        if ($this->internal_tag) {
            $parts[] = "No. {$this->internal_tag}";
        }

        return implode(' | ', $parts);
    }

    public function isEligibleForBreeding(): bool
    {
        if ($this->birth_date == null) {
            return false;
        }

        $ageInYears = $this->birth_date?->diffInYears(now());

        $minimumBreedingAge = 2;

        return $ageInYears >= $minimumBreedingAge;
    }

    public function isAvailable(): bool
    {
        return $this->cattle_status === CattleStatus::AVAILABLE;
    }

    public function getProfilePhotoUrl(?string $conversionName = null): ?string
    {
        $media = $this->getFirstMedia('profile_photo');

        if (!$media) {
            return null;
        }

        if ($conversionName === null) {
            return route('media.show', [
                'media' => $media->id,
            ]);
        }

        if (!$media->hasGeneratedConversion($conversionName)) {
            return null;
        }

        return route('media.show', [
            'media'             => $media->id,
            'conversion_name'   => $conversionName,
        ]);
    }


    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('profile_photo')
            ->acceptsMimeTypes(['image/jpeg', 'image/png', 'image/webp'])
            ->useDisk('public')
            ->singleFile();

        $this->addMediaCollection('documents')
            ->useDisk('local');
    }

    public function registerMediaConversions(Media $media = null): void
    {
        $this->addMediaConversion('thumb')
            ->fit(Fit::Crop, 200, 200)
            ->sharpen(5)
            ->quality(80)
            ->format('webp')
            ->performOnCollections('profile_photo');

        $this->addMediaConversion('preview')
            ->fit(Fit::Crop, 400, 400)
            ->sharpen(5)
            ->quality(85)
            ->format('webp')
            ->performOnCollections('profile_photo');
    }
}
