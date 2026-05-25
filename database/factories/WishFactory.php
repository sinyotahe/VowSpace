<?php

namespace Database\Factories;

use App\Models\Invitation;
use App\Models\Wish;
use Illuminate\Database\Eloquent\Factories\Factory;

class WishFactory extends Factory
{
    protected $model = Wish::class;

    public function definition(): array
    {
        return [
            'invitation_id' => Invitation::factory(),
            'name' => fake()->name(),
            'message' => fake()->realText(100),
            'emoji' => fake()->optional()->randomElement(['🎉', '❤️', '🙏', '💕', '🎊']),
            'is_approved' => fake()->boolean(80),
        ];
    }

    public function approved(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_approved' => true,
        ]);
    }
}
