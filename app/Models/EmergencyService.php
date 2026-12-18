<?php

namespace App\Models;

use Database\Factories\EmergencyServiceFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['title', 'icon_url', 'sort_order', 'is_active'])]
class EmergencyService extends Model
{
    /** @use HasFactory<EmergencyServiceFactory> */
    use HasFactory;

    /**
     * @var array<string, string>
     */
    protected $casts = [
        'sort_order' => 'integer',
        'is_active' => 'boolean',
    ];

    /**
     * Scope query to active emergency services.
     *
     * @param  Builder<EmergencyService>  $query
     * @return Builder<EmergencyService>
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }
}
