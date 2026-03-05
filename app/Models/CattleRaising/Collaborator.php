<?php

namespace App\Models\CattleRaising;

use App\Traits\Models\Disabled;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


/**
 * 
 *
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Collaborator disabled()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Collaborator enabled()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Collaborator newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Collaborator newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Collaborator query()
 * @property int $id
 * @property string $name
 * @property string|null $role
 * @property string|null $organization
 * @property string|null $phone
 * @property string|null $email
 * @property \Illuminate\Support\Carbon|null $disabled_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Collaborator whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Collaborator whereDisabledAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Collaborator whereEmail($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Collaborator whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Collaborator whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Collaborator whereOrganization($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Collaborator wherePhone($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Collaborator whereRole($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Collaborator whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class Collaborator extends Model
{
    use HasFactory, Disabled;

    protected $table = 'collaborators';

    protected $fillable = [
        'name',
        'role',
        'organization',
        'phone',
        'email',
        'disabled_at'
    ];

    protected $casts = [
        'disabled_at' => 'datetime'
    ];
}
