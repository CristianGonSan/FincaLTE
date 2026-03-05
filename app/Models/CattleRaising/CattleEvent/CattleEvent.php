<?php

namespace App\Models\CattleRaising\CattleEvent;

use App\Enums\CattleRaising\CattleEventType;
use App\Models\CattleRaising\Cattle;
use App\Models\User;
use App\Wrappers\CattleEvent\DataWrapper;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;


/**
 * 
 *
 * @property mixed $event_type
 * @property-read Cattle|null $cattle
 * @property-read \Spatie\MediaLibrary\MediaCollections\Models\Collections\MediaCollection<int, Media> $media
 * @property-read int|null $media_count
 * @property-read User|null $user
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CattleEvent newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CattleEvent newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CattleEvent query()
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\CattleRaising\CattleEvent\CattleEventMedication> $eventMedications
 * @property-read int|null $event_medications_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\CattleRaising\CattleEvent\CattleEventCollaborator> $eventCollaborators
 * @property-read int|null $event_collaborators_count
 * @property int $id
 * @property int $cattle_id
 * @property int|null $user_id
 * @property string|null $title
 * @property \Illuminate\Support\Carbon $event_date
 * @property string|null $notes
 * @property array<array-key, mixed>|null $data
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CattleEvent whereCattleId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CattleEvent whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CattleEvent whereData($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CattleEvent whereEventDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CattleEvent whereEventType($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CattleEvent whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CattleEvent whereNotes($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CattleEvent whereTitle($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CattleEvent whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CattleEvent whereUserId($value)
 * @mixin \Eloquent
 */
class CattleEvent extends Model implements HasMedia
{
    use InteractsWithMedia;

    protected $fillable = [
        'cattle_id',
        'user_id',
        'title',
        'event_type',
        'event_date',
        'notes',
        'data',
    ];

    protected $casts = [
        'event_type' => CattleEventType::class,
        'event_date' => 'datetime',
        'data'       => 'array'
    ];

    public function getDataWrapper(): DataWrapper
    {
        return new DataWrapper($this->data ?? [], $this->event_type);
    }

    public function cattle(): BelongsTo
    {
        return $this->belongsTo(Cattle::class, 'cattle_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function eventMedications(): HasMany
    {
        return $this->hasMany(CattleEventMedication::class);
    }

    public function eventCollaborators(): HasMany
    {
        return $this->hasMany(CattleEventCollaborator::class);
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('documents')
            ->useDisk('local');
    }

    public function registerMediaConversions(Media $media = null): void {}
}
