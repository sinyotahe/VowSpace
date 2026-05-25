<?php

namespace Database\Factories;

use App\Models\Invitation;
use App\Models\PageVisit;
use Illuminate\Database\Eloquent\Factories\Factory;

class PageVisitFactory extends Factory
{
    protected $model = PageVisit::class;

    public function definition(): array
    {
        return [
            'invitation_id' => Invitation::factory(),
            'visitor_ip' => fake()->ipv4(),
            'device_type' => fake()->randomElement(['mobile', 'desktop', 'tablet']),
            'referrer' => fake()->optional()->randomElement([
                'https://instagram.com',
                'https://facebook.com',
                'https://wa.me',
                null,
            ]),
        ];
    }
}
