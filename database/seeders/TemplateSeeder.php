<?php

namespace Database\Seeders;

use App\Models\Template;
use Illuminate\Database\Seeder;

class TemplateSeeder extends Seeder
{
    public function run(): void
    {
        $templates = [
            ['name' => 'Elegant', 'slug' => 'elegant', 'category' => 'Elegant', 'preview_color' => 'from-rose-400 to-pink-600', 'is_premium' => false],
            ['name' => 'Modern', 'slug' => 'modern', 'category' => 'Modern', 'preview_color' => 'from-slate-400 to-gray-600', 'is_premium' => false],
            ['name' => 'Floral', 'slug' => 'floral', 'category' => 'Floral', 'preview_color' => 'from-purple-400 to-pink-500', 'is_premium' => true],
            ['name' => 'Minimalist', 'slug' => 'minimalist', 'category' => 'Minimalist', 'preview_color' => 'from-stone-300 to-stone-500', 'is_premium' => false],
            ['name' => 'Luxury', 'slug' => 'luxury', 'category' => 'Luxury', 'preview_color' => 'from-amber-400 to-yellow-600', 'is_premium' => true],
            ['name' => 'Islamic', 'slug' => 'islamic', 'category' => 'Islamic', 'preview_color' => 'from-emerald-400 to-teal-600', 'is_premium' => false],
            ['name' => 'Traditional', 'slug' => 'traditional', 'category' => 'Traditional', 'preview_color' => 'from-red-400 to-orange-500', 'is_premium' => false],
            ['name' => 'Luxury Gold', 'slug' => 'luxury-gold', 'category' => 'Luxury', 'preview_color' => 'from-yellow-300 to-amber-600', 'is_premium' => true],
        ];

        foreach ($templates as $template) {
            Template::create($template);
        }

        $this->command->info('8 templates seeded successfully!');
    }
}
