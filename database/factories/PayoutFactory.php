<?php

namespace Database\Factories;

use App\Models\Payout;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class PayoutFactory extends Factory
{
    protected $model = Payout::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'amount' => fake()->randomFloat(2, 50000, 1000000),
            'status' => 'pending',
            'method' => fake()->randomElement(['bank', 'ewallet']),
            'details' => json_encode([
                'bank_name' => fake()->randomElement(['BCA', 'BNI', 'Mandiri', 'BRI']),
                'account_number' => fake()->numerify('##########'),
                'account_name' => fake()->name(),
            ]),
            'processed_at' => null,
        ];
    }

    public function completed(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'completed',
            'processed_at' => now(),
        ]);
    }
}
