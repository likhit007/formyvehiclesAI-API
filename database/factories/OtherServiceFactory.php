<?php

namespace Database\Factories;

use App\Models\OtherService;
use App\Models\ServiceCategory;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<OtherService>
 */
class OtherServiceFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'service_category_id' => ServiceCategory::factory(),
            'title' => ucwords(fake()->unique()->words(2, true)),
            'image_url' => '/storage/services/'.fake()->unique()->slug(2).'.png',
            'sort_order' => 0,
            'is_active' => true,
        ];
    }

    /**
     * Indicate that the service is inactive.
     */
    public function inactive(): static
    {
        return $this->state(fn (array $attributes): array => [
            'is_active' => false,
        ]);
    }
}
