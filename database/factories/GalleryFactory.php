<?php

namespace Database\Factories;

use App\Models\Gallery;
use App\Models\Invitation;
use Illuminate\Database\Eloquent\Factories\Factory;

class GalleryFactory extends Factory
{
    protected $model = Gallery::class;

    public function definition(): array
    {
        return [
            'invitation_id' => Invitation::factory(),
            'type' => 'image',
            'path' => 'galleries/' . fake()->uuid() . '.jpg',
            'thumbnail_path' => null,
            'caption' => fake()->optional()->realText(30),
            'sort_order' => fake()->numberBetween(0, 100),
        ];
    }
}
