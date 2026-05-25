<?php

namespace Database\Factories;

use App\Models\Invitation;
use App\Models\InvitationSection;
use Illuminate\Database\Eloquent\Factories\Factory;

class InvitationSectionFactory extends Factory
{
    protected $model = InvitationSection::class;

    public function definition(): array
    {
        $keys = ['hero', 'couple', 'event', 'countdown', 'story', 'gallery', 'video', 'rsvp', 'wishes', 'gift', 'maps', 'footer'];

        return [
            'invitation_id' => Invitation::factory(),
            'section_key' => fake()->randomElement($keys),
            'layout' => 'default',
            'animation' => 'fade-up',
            'is_enabled' => true,
            'sort_order' => fake()->numberBetween(0, 100),
            'content' => [],
        ];
    }
}
