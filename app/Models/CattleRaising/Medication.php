<?php

namespace App\Models\CattleRaising;

use App\Traits\Models\Disabled;
use App\Traits\Models\TruncatesText;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * 
 *
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Medication disabled()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Medication enabled()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Medication newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Medication newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Medication query()
 * @property int $id
 * @property string $name
 * @property string|null $therapeutic_use
 * @property string|null $active_ingredient
 * @property string|null $route_of_administration
 * @property \Illuminate\Support\Carbon|null $disabled_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Medication whereActiveIngredient($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Medication whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Medication whereDisabledAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Medication whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Medication whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Medication whereRouteOfAdministration($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Medication whereTherapeuticUse($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Medication whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class Medication extends Model
{
    use HasFactory, Disabled, TruncatesText;

    protected $table = 'medications';

    protected $fillable = [
        'name',
        'therapeutic_use',
        'active_ingredient',
        'route_of_administration',
        'disabled_at'
    ];

    protected $casts = [
        'disabled_at' => 'datetime'
    ];
}
