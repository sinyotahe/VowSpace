<?php

namespace Database\Factories;

use App\Models\Template;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class TemplateFactory extends Factory
{
    protected $model = Template::class;

    public function definition(): array
    {
        $categories = ['Elegant', 'Modern', 'Floral', 'Minimalist', 'Luxury', 'Islamic', 'Traditional'];
        $category = fake()->randomElement($categories);

        return [
            'user_id' => User::factory(),
            'name' => fake()->words(2, true),
            'slug' => Str::slug(fake()->words(2, true)) . '-' . Str::random(4),
            'category' => $category,
            'preview_color' => fake()->randomElement([
                'from-rose-400 to-pink-600',
                'from-slate-400 to-gray-600',
                'from-purple-400 to-pink-500',
                'from-stone-300 to-stone-500',
                'from-amber-400 to-yellow-600',
                'from-emerald-400 to-teal-600',
            ]),
            'is_premium' => false,
            'price' => 0.00,
            'revenue_sharing_enabled' => true,
            'is_active' => true,
            'status' => 'approved',
            'features' => json_encode(['Fully responsive', 'Easy to customize', 'Modern design']),
            'design_assets' => null,
            'thumbnail' => null,
        ];
    }

    public function premium(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_premium' => true,
            'price' => fake()->randomFloat(2, 50000, 200000),
        ]);
    }

    public function pending(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'pending',
        ]);
    }
}
