<?php

namespace Database\Factories;

use App\Models\Checkin;
use App\Models\Invitation;
use Illuminate\Database\Eloquent\Factories\Factory;

class CheckinFactory extends Factory
{
    protected $model = Checkin::class;

    public function definition(): array
    {
        return [
            'invitation_id' => Invitation::factory(),
            'guest_name' => fake()->name(),
            'phone' => fake()->phoneNumber(),
            'checked_in_at' => now(),
        ];
    }
}
