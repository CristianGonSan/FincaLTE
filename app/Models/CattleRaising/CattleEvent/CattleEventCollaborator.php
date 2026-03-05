<?php

namespace App\Models\CattleRaising\CattleEvent;

use App\Models\CattleRaising\Collaborator;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;


/**
 * 
 *
 * @property-read \App\Models\CattleRaising\CattleEvent\CattleEvent|null $cattleEvent
 * @property-read Collaborator|null $collaborator
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CattleEventCollaborator newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CattleEventCollaborator newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CattleEventCollaborator query()
 * @property int $id
 * @property int $cattle_event_id
 * @property int|null $collaborator_id
 * @property string|null $role_in_activity
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CattleEventCollaborator whereCattleEventId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CattleEventCollaborator whereCollaboratorId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CattleEventCollaborator whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CattleEventCollaborator whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CattleEventCollaborator whereRoleInActivity($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CattleEventCollaborator whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class CattleEventCollaborator extends Model
{
    protected $table = 'cattle_events_collaborators';

    protected $fillable = [
        'cattle_event_id',
        'collaborator_id',
        'role_in_activity'
    ];

    public function cattleEvent(): BelongsTo
    {
        return $this->belongsTo(CattleEvent::class, 'cattle_event_id');
    }

    public function collaborator(): BelongsTo
    {
        return $this->belongsTo(Collaborator::class);
    }
}
