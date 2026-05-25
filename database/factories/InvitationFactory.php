<?php

namespace Database\Factories;

use App\Models\Invitation;
use App\Models\Template;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class InvitationFactory extends Factory
{
    protected $model = Invitation::class;

    public function definition(): array
    {
        $groom = fake()->firstName('male');
        $bride = fake()->firstName('female');

        return [
            'user_id' => User::factory(),
            'template_id' => Template::factory(),
            'slug' => Str::slug($groom . '-' . $bride) . '-' . Str::random(4),
            'bride_name' => $bride,
            'groom_name' => $groom,
            'wedding_date' => fake()->dateTimeBetween('+1 month', '+6 months'),
            'wedding_time' => fake()->randomElement(['08:00', '09:00', '10:00', '13:00', '15:00', '18:00']),
            'venue_name' => fake()->company(),
            'venue_address' => fake()->address(),
            'quote_text' => fake()->realText(100),
            'status' => 'draft',
            'theme_color' => fake()->randomElement(['rose-500', 'blue-500', 'purple-500', 'emerald-500']),
            'font_family' => fake()->randomElement(['serif', 'sans-serif', 'display']),
            'show_countdown' => true,
            'maps_embed_url' => null,
            'rsvp_deadline' => fake()->dateTimeBetween('+1 month', '+3 months'),
            'rsvp_show_food_preference' => false,
            'rsvp_show_guest_count' => true,
            'wishes_moderation' => true,
            'footer_text' => 'Terima kasih atas doa dan restu para tamu undangan',
            'copyright_text' => 'VowSpace',
            'groom_parents' => fake()->name('male') . ' & ' . fake()->name('female'),
            'bride_parents' => fake()->name('male') . ' & ' . fake()->name('female'),
        ];
    }

    public function published(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'published',
        ]);
    }

    public function archived(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'archived',
        ]);
    }
}
