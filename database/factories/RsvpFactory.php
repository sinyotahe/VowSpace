<?php

namespace Database\Factories;

use App\Models\Invitation;
use App\Models\Rsvp;
use Illuminate\Database\Eloquent\Factories\Factory;

class RsvpFactory extends Factory
{
    protected $model = Rsvp::class;

    public function definition(): array
    {
        return [
            'invitation_id' => Invitation::factory(),
            'name' => fake()->name(),
            'phone' => fake()->phoneNumber(),
            'status' => fake()->randomElement(['pending', 'attending', 'not_attending']),
            'guest_count' => fake()->numberBetween(1, 5),
            'food_preference' => fake()->optional()->randomElement(['no preference', 'vegetarian', 'seafood', 'chicken', 'beef']),
            'message' => fake()->optional()->realText(100),
            'responded_at' => now(),
        ];
    }

    public function attending(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'attending',
            'responded_at' => now(),
        ]);
    }

    public function notAttending(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'not_attending',
            'responded_at' => now(),
        ]);
    }
}
