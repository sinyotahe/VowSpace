<?php

namespace Database\Factories;

use App\Models\Guest;
use App\Models\Invitation;
use Illuminate\Database\Eloquent\Factories\Factory;

class GuestFactory extends Factory
{
    protected $model = Guest::class;

    public function definition(): array
    {
        return [
            'invitation_id' => Invitation::factory(),
            'name' => fake()->name(),
            'phone' => fake()->phoneNumber(),
            'email' => fake()->safeEmail(),
            'group' => fake()->randomElement(['family', 'friend', 'coworker', 'neighbor']),
            'category' => fake()->randomElement(['vip', 'regular']),
            'notes' => fake()->optional()->realText(50),
        ];
    }
}
