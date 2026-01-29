<?php

namespace Database\Factories;

use App\Models\Tenant;
use Illuminate\Database\Eloquent\Factories\Factory;
use Psy\Util\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Event>
 */
class EventFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'tenant_id' => Tenant::query()->first(),
            'device_uid' => 'DEV-' . $this->faker->numerify('####'),
            'uid' => 'evt_' . $this->faker->numerify('#####'),
            'type' => 'location',
            'occurred_at' => $this->faker->dateTimeBetween('-1 week', 'now'),
            'payload' => [
                'lat' => $this->faker->latitude,
                'lng' => $this->faker->longitude,
                'accuracy' => $this->faker->numberBetween(1, 50),
            ],
        ];
    }
}
