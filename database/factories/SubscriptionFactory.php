<?php

namespace Database\Factories;

use App\Models\Subscription;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class SubscriptionFactory extends Factory
{
    protected $model = Subscription::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'plan' => fake()->randomElement(['basic', 'premium', 'exclusive']),
            'status' => 'active',
            'started_at' => now(),
            'expires_at' => now()->addMonth(),
        ];
    }

    public function premium(): static
    {
        return $this->state(fn (array $attributes) => [
            'plan' => 'premium',
        ]);
    }

    public function exclusive(): static
    {
        return $this->state(fn (array $attributes) => [
            'plan' => 'exclusive',
        ]);
    }

    public function expired(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'expired',
            'expires_at' => now()->subDay(),
        ]);
    }
}
