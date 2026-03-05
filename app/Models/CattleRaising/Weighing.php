<?php

namespace App\Models\CattleRaising;

use App\Enums\CattleRaising\WeighingType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;



/**
 * 
 *
 * @property WeighingType $weighing_type
 * @property-read \App\Models\CattleRaising\Cattle|null $cattle
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Weighing newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Weighing newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Weighing query()
 * @property int $id
 * @property numeric $weight
 * @property \Illuminate\Support\Carbon $weighing_date
 * @property string|null $notes
 * @property int $cattle_id
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Weighing whereCattleId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Weighing whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Weighing whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Weighing whereNotes($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Weighing whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Weighing whereWeighingDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Weighing whereWeighingType($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Weighing whereWeight($value)
 * @mixin \Eloquent
 */
class Weighing extends Model
{
    use HasFactory;

    protected $fillable = [
        'cattle_id',
        'weight',
        'weighing_date',
        'weighing_type',
        'notes',
    ];

    protected $casts = [
        'weight'        => 'decimal:3',
        'weighing_date' => 'date',

        'weighing_type' => WeighingType::class
    ];

    public function cattle()
    {
        return $this->belongsTo(Cattle::class);
    }
}
