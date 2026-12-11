<?php

namespace App\Models;

use Database\Factories\VehicleFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'user_id',
    'vehicle_type_id',
    'brand_id',
    'vehicle_model_id',
    'registration_number',
    'vehicle_type',
    'model_name',
    'year',
    'fuel_type',
    'gear_type',
    'color',
    'category',
    'seating_capacity',
    'mileage_km',
    'is_taxi',
    'image_url',
    'is_active',
])]
class Vehicle extends Model
{
    /** @use HasFactory<VehicleFactory> */
    use HasFactory;

    /**
     * @var array<string, string>
     */
    protected $casts = [
        'user_id' => 'integer',
        'vehicle_type_id' => 'integer',
        'brand_id' => 'integer',
        'vehicle_model_id' => 'integer',
        'year' => 'integer',
        'mileage_km' => 'float',
        'is_taxi' => 'boolean',
        'is_active' => 'boolean',
    ];

    /**
     * Invalidate cached vehicle work descriptions when relevant vehicle specs change.
     */
    protected static function booted(): void
    {
        static::updated(function (Vehicle $vehicle): void {
            if ($vehicle->wasChanged(['brand_id', 'vehicle_model_id', 'model_name', 'year', 'fuel_type', 'gear_type'])) {
                $vehicle->works()->update([
                    'description' => null,
                    'description_status' => VehicleWork::DESCRIPTION_STATUS_PENDING,
                    'description_skip_reason' => null,
                    'description_generated_at' => null,
                ]);
            }
        });
    }

    /**
     * Fall back to the associated vehicle model's image_url when the vehicle has none.
     */
    protected function imageUrl(): Attribute
    {
        return Attribute::get(function (?string $value): ?string {
            if (is_string($value) && trim($value) !== '') {
                return $value;
            }

            if ($this->relationLoaded('vehicleModel')) {
                return $this->vehicleModel?->image_url;
            }

            return $value;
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
     * @return BelongsTo<VehicleType, $this>
     */
    public function vehicleType(): BelongsTo
    {
        return $this->belongsTo(VehicleType::class);
    }

    /**
     * @return BelongsTo<Brand, $this>
     */
    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class);
    }

    /**
     * @return BelongsTo<VehicleModel, $this>
     */
    public function vehicleModel(): BelongsTo
    {
        return $this->belongsTo(VehicleModel::class);
    }

    /**
     * @return HasMany<VehicleWork, $this>
     */
    public function works(): HasMany
    {
        return $this->hasMany(VehicleWork::class);
    }

    /**
     * @return HasMany<Conversation, $this>
     */
    public function conversations(): HasMany
    {
        return $this->hasMany(Conversation::class);
    }
}
