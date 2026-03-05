<?php

namespace App\Models\CattleRaising\CattleEvent;

use App\Enums\CattleRaising\DoseUnit;
use App\Models\CattleRaising\Medication;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;



/**
 * 
 *
 * @property mixed $dose_unit
 * @property-read \App\Models\CattleRaising\CattleEvent\CattleEvent|null $cattleEvent
 * @property-read Medication|null $medication
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CattleEventMedication newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CattleEventMedication newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CattleEventMedication query()
 * @property int $id
 * @property int $cattle_event_id
 * @property int|null $medication_id
 * @property numeric|null $dose_amount
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CattleEventMedication whereCattleEventId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CattleEventMedication whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CattleEventMedication whereDoseAmount($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CattleEventMedication whereDoseUnit($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CattleEventMedication whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CattleEventMedication whereMedicationId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CattleEventMedication whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class CattleEventMedication extends Model
{
    use HasFactory;

    protected $table = 'cattle_events_medications';

    protected $fillable = [
        'cattle_event_id',
        'medication_id',
        'dose_amount',
        'dose_unit',
    ];

    protected $casts = [
        'dose_amount'   => 'decimal:3',
        'dose_unit'     => DoseUnit::class
    ];

    public function cattleEvent(): BelongsTo
    {
        return $this->belongsTo(CattleEvent::class, 'cattle_event_id');
    }

    public function medication(): BelongsTo
    {
        return $this->belongsTo(Medication::class, 'medication_id');
    }
}
