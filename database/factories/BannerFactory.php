<?php

namespace Database\Factories;

use App\Enums\BannerType;
use App\Models\Banner;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Banner>
 */
class BannerFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'type' => BannerType::Top,
            'url' => '/storage/banners/'.fake()->unique()->slug(2).'.png',
            'sort_order' => 0,
            'is_active' => true,
        ];
    }

    /**
     * Indicate that the banner is a top carousel banner.
     */
    public function top(): static
    {
        return $this->state(fn (array $attributes): array => [
            'type' => BannerType::Top,
        ]);
    }

    /**
     * Indicate that the banner is a mid-screen promo banner.
     */
    public function promo(): static
    {
        return $this->state(fn (array $attributes): array => [
            'type' => BannerType::Promo,
        ]);
    }

    /**
     * Indicate that the banner is inactive.
     */
    public function inactive(): static
    {
        return $this->state(fn (array $attributes): array => [
            'is_active' => false,
        ]);
    }
}
