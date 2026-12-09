<?php

namespace App\Models;

use App\Enums\VehicleWorkCycle;
use Database\Factories\VehicleWorkFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'user_id',
    'vehicle_id',
    'type_id',
    'title',
    'date',
    'cycle',
    'status',
    'notes',
    'description',
    'description_status',
    'description_skip_reason',
    'description_generated_at',
    'description_last_attempt_at',
    'description_version',
])]
class VehicleWork extends Model
{
    /** @use HasFactory<VehicleWorkFactory> */
    use HasFactory;

    public const DESCRIPTION_STATUS_PENDING = 'pending';

    public const DESCRIPTION_STATUS_GENERATING = 'generating';

    public const DESCRIPTION_STATUS_GENERATED = 'generated';

    public const DESCRIPTION_STATUS_SKIPPED = 'skipped';

    public const DESCRIPTION_STATUS_FAILED = 'failed';

    /**
     * @var array<string, mixed>
     */
    protected $attributes = [
        'status' => 0,
        'description_status' => self::DESCRIPTION_STATUS_PENDING,
    ];

    /**
     * @var array<string, string>
     */
    protected $casts = [
        'user_id' => 'integer',
        'vehicle_id' => 'integer',
        'type_id' => 'integer',
        'date' => 'date',
        'cycle' => VehicleWorkCycle::class,
        'status' => 'integer',
        'description' => 'array',
        'description_generated_at' => 'datetime',
        'description_last_attempt_at' => 'datetime',
        'description_version' => 'integer',
    ];

    /**
     * Reset cached AI description when relevant service fields change.
     */
    protected static function booted(): void
    {
        static::updating(function (VehicleWork $work): void {
            if ($work->isDirty(['title', 'type_id', 'date', 'vehicle_id'])) {
                $work->description = null;
                $work->description_status = self::DESCRIPTION_STATUS_PENDING;
                $work->description_skip_reason = null;
                $work->description_generated_at = null;
            }
        });
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return BelongsTo<Vehicle, $this>
     */
    public function vehicle(): BelongsTo
    {
        return $this->belongsTo(Vehicle::class);
    }

    /**
     * @return BelongsTo<VehicleWorkType, $this>
     */
    public function workType(): BelongsTo
    {
        return $this->belongsTo(VehicleWorkType::class, 'type_id');
    }

    /**
     * @return BelongsTo<VehicleWorkType, $this>
     */
    public function type(): BelongsTo
    {
        return $this->belongsTo(VehicleWorkType::class, 'type_id');
    }
}
