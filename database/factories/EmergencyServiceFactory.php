<?php

namespace Database\Factories;

use App\Models\EmergencyService;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<EmergencyService>
 */
class EmergencyServiceFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => ucwords(fake()->unique()->words(2, true)),
            'icon_url' => '/storage/emergency/'.fake()->unique()->slug(2).'.png',
            'sort_order' => 0,
            'is_active' => true,
        ];
    }

    /**
     * Indicate that the emergency service is inactive.
     */
    public function inactive(): static
    {
        return $this->state(fn (array $attributes): array => [
            'is_active' => false,
        ]);
    }
}
