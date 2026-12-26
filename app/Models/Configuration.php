<?php

namespace App\Models;

use Carbon\Carbon;
use Database\Factories\ConfigurationFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Concerns\Usesid;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
/**
 * @property int $id
 * @property string $name
 * @property Carbon $created_at
 * @property Carbon $updated_at
 */
class Configuration extends Model
{
    /** @use HasFactory<ConfigurationFactory> */
    use HasFactory;

   protected $fillable = [
    'name',
    'user_id',
    'platform',
    'policy',
    'wifi',
    'enrollment_agent_release_id',
];
public function user(): BelongsTo
{
    return $this->belongsTo(User::class);
}
     protected function casts(): array
    {
        return ['policy' => 'array', 'wifi' => 'encrypted:array'];
    }

    public function activeEnrollment(): HasOne
    {
        return $this->hasOne(Enrollment::class)->where('status', 'active');
    }

    public function devices(): HasMany
    {
        return $this->hasMany(Device::class);
    }

    public function enrollmentAgentRelease(): BelongsTo
    {
        return $this->belongsTo(AgentRelease::class, 'enrollment_agent_release_id');
    }
}
