<?php

namespace App\Models\CattleRaising;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * 
 *
 * @property-read \App\Models\CattleRaising\Cattle|null $cattle
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Milking newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Milking newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Milking query()
 * @property int $id
 * @property numeric $milk_quantity
 * @property \Illuminate\Support\Carbon $milking_date
 * @property string|null $notes
 * @property int $cattle_id
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Milking whereCattleId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Milking whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Milking whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Milking whereMilkQuantity($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Milking whereMilkingDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Milking whereNotes($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Milking whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class Milking extends Model
{

    protected $fillable = [
        'cattle_id',
        'milk_quantity',
        'milking_date',
        'notes',
    ];

    protected $casts = [
        'milk_quantity' => 'decimal:3',
        'milking_date'  => 'date',
    ];

    public function cattle(): BelongsTo
    {
        return $this->belongsTo(Cattle::class);
    }
}
