<?php

namespace App\Models\CattleRaising;

use App\Traits\Models\Disabled;
use App\Traits\Models\TruncatesText;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;


/**
 * 
 *
 * @property int $id
 * @property string $name
 * @property string|null $description
 * @property \Illuminate\Support\Carbon|null $disabled_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\CattleRaising\Cattle> $cattle
 * @property-read int|null $cattle_count
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Breed disabled()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Breed enabled()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Breed newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Breed newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Breed query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Breed whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Breed whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Breed whereDisabledAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Breed whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Breed whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Breed whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class Breed extends Model
{
    use Disabled, TruncatesText;

    protected $table = 'breeds';

    protected $fillable = [
        'name',
        'description',
        'disabled_at'
    ];

    protected $casts = [
        'disabled_at' => 'datetime'
    ];

    public function cattle(): HasMany
    {
        return $this->hasMany(Cattle::class, 'breed_id');
    }
}
