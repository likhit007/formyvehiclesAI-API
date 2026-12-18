<?php

namespace App\Models;

use App\Enums\BannerType;
use Database\Factories\BannerFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['type', 'url', 'sort_order', 'is_active'])]
class Banner extends Model
{
    /** @use HasFactory<BannerFactory> */
    use HasFactory;

    /**
     * @var array<string, string>
     */
    protected $casts = [
        'type' => BannerType::class,
        'sort_order' => 'integer',
        'is_active' => 'boolean',
    ];

    /**
     * Scope query to active banners.
     *
     * @param  Builder<Banner>  $query
     * @return Builder<Banner>
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope query to banners of a given type.
     *
     * @param  Builder<Banner>  $query
     * @return Builder<Banner>
     */
    public function scopeOfType(Builder $query, BannerType $type): Builder
    {
        return $query->where('type', $type);
    }
}
