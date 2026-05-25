<?php

namespace Database\Seeders;

use App\Models\Template;
use Illuminate\Database\Seeder;

class MvpTemplateSeeder extends Seeder
{
    public function run(): void
    {
        $templates = [
            [
                'name' => 'Minimal Elegant',
                'slug' => 'minimal-elegant',
                'category' => 'elegan',
                'description' => 'Template undangan dengan desain minimalis yang elegan. Cocok untuk pernikahan modern dengan sentuhan classy.',
                'preview_color' => 'from-stone-100 to-stone-300',
                'is_premium' => false,
                'is_active' => true,
                'price' => 0,
                'features' => json_encode([
                    'Desain minimalis elegan',
                    'Tipografi luxury serif (Playfair Display)',
                    'White-space layout yang lapang',
                    'Animasi soft fade',
                    'Galeri cinematic',
                    'RSVP form elegan',
                    'Mobile responsive',
                ]),
                'status' => 'approved',
                'theme_config' => json_encode([
                    'theme_color' => 'rose',
                    'font_family' => 'playfair-display,inter',
                    'suggested_pattern' => 'none',
                    'supported_sections' => [
                        ['key' => 'hero', 'layout' => 'fullscreen', 'animation' => 'fade-up'],
                        ['key' => 'couple', 'layout' => 'default', 'animation' => 'fade-up'],
                        ['key' => 'event', 'layout' => 'default', 'animation' => 'fade-up'],
                        ['key' => 'countdown', 'layout' => 'basic', 'animation' => 'fade-up'],
                        ['key' => 'story', 'layout' => 'default', 'animation' => 'fade-up'],
                        ['key' => 'gallery', 'layout' => 'grid', 'animation' => 'fade-up'],
                        ['key' => 'rsvp', 'layout' => 'inline', 'animation' => 'fade-up'],
                        ['key' => 'wishes', 'layout' => 'card', 'animation' => 'fade-up'],
                        ['key' => 'gift', 'layout' => 'bank', 'animation' => 'fade-up'],
                        ['key' => 'maps', 'layout' => 'default', 'animation' => 'fade-up'],
                        ['key' => 'footer', 'layout' => 'minimal', 'animation' => 'fade-up'],
                    ],
                ]),
            ],
            [
                'name' => 'Floral Romance',
                'slug' => 'floral-romance',
                'category' => 'romantis',
                'description' => 'Template dengan dekorasi floral yang romantis. Cocok untuk pernikahan dengan tema taman atau outdoor.',
                'preview_color' => 'from-pink-100 to-rose-200',
                'is_premium' => false,
                'is_active' => true,
                'price' => 0,
                'features' => json_encode([
                    'Dekorasi botanical yang cantik',
                    'Aksen watercolor',
                    'Animasi floating flower',
                    'Palet warna pastel (pink, lavender, cream)',
                    'Tipografi romantis (Cormorant Garamond)',
                    'Transisi lembut antar section',
                    'Mobile responsive',
                ]),
                'status' => 'approved',
                'theme_config' => json_encode([
                    'theme_color' => 'pink',
                    'font_family' => 'cormorant-garamond,source-sans-3',
                    'suggested_pattern' => 'dots',
                    'supported_sections' => [
                        ['key' => 'hero', 'layout' => 'fullscreen', 'animation' => 'fade-up'],
                        ['key' => 'couple', 'layout' => 'default', 'animation' => 'fade-up'],
                        ['key' => 'event', 'layout' => 'default', 'animation' => 'fade-up'],
                        ['key' => 'countdown', 'layout' => 'basic', 'animation' => 'fade-up'],
                        ['key' => 'story', 'layout' => 'default', 'animation' => 'fade-up'],
                        ['key' => 'gallery', 'layout' => 'grid', 'animation' => 'fade-up'],
                        ['key' => 'rsvp', 'layout' => 'inline', 'animation' => 'fade-up'],
                        ['key' => 'wishes', 'layout' => 'card', 'animation' => 'fade-up'],
                        ['key' => 'gift', 'layout' => 'bank', 'animation' => 'fade-up'],
                        ['key' => 'maps', 'layout' => 'default', 'animation' => 'fade-up'],
                        ['key' => 'footer', 'layout' => 'minimal', 'animation' => 'fade-up'],
                    ],
                ]),
            ],
            [
                'name' => 'Islamic Elegant',
                'slug' => 'islamic-elegant',
                'category' => 'islami',
                'description' => 'Template undangan pernikahan Islami dengan ornamen elegan. Dilengkapi aksara Arab dan kutipan Quran.',
                'preview_color' => 'from-emerald-900 to-amber-800',
                'is_premium' => true,
                'is_active' => true,
                'price' => 50000,
                'features' => json_encode([
                    'Ornamen Islamic eksklusif',
                    'Aksen tipografi Arab',
                    'Palet warna earth-tone (emerald, gold, cream)',
                    'Pembukaan Bismillah',
                    'Kutipan ayat Quran',
                    'Dukungan tanggal Hijriah',
                    'Animasi yang khidmat',
                    'Mobile responsive',
                ]),
                'status' => 'approved',
                'theme_config' => json_encode([
                    'theme_color' => 'emerald',
                    'font_family' => 'lora,inter',
                    'suggested_pattern' => 'none',
                    'supported_sections' => [
                        ['key' => 'hero', 'layout' => 'fullscreen', 'animation' => 'fade-up'],
                        ['key' => 'couple', 'layout' => 'default', 'animation' => 'fade-up'],
                        ['key' => 'event', 'layout' => 'default', 'animation' => 'fade-up'],
                        ['key' => 'countdown', 'layout' => 'basic', 'animation' => 'fade-up'],
                        ['key' => 'story', 'layout' => 'default', 'animation' => 'fade-up'],
                        ['key' => 'gallery', 'layout' => 'grid', 'animation' => 'fade-up'],
                        ['key' => 'rsvp', 'layout' => 'inline', 'animation' => 'fade-up'],
                        ['key' => 'wishes', 'layout' => 'card', 'animation' => 'fade-up'],
                        ['key' => 'gift', 'layout' => 'bank', 'animation' => 'fade-up'],
                        ['key' => 'maps', 'layout' => 'default', 'animation' => 'fade-up'],
                        ['key' => 'footer', 'layout' => 'minimal', 'animation' => 'fade-up'],
                    ],
                ]),
            ],
            [
                'name' => 'Korean Soft Minimal',
                'slug' => 'korean-soft-minimal',
                'category' => 'modern',
                'description' => 'Template dengan gaya Korea aesthetic. Soft, minimal, dan romantis dengan sentuhan film-style.',
                'preview_color' => 'from-amber-50 to-rose-100',
                'is_premium' => false,
                'is_active' => true,
                'price' => 0,
                'features' => json_encode([
                    'Desain ala Korea aesthetic',
                    'Palet warna netral (ivory, beige, warm gray)',
                    'Efek soft blur (glassmorphism)',
                    'Galeri film-style',
                    'Transisi lembut antar section',
                    'Vertical storytelling flow',
                    'Mobile responsive',
                ]),
                'status' => 'approved',
                'theme_config' => json_encode([
                    'theme_color' => 'amber',
                    'font_family' => 'dm-serif-display,dm-sans',
                    'suggested_pattern' => 'none',
                    'supported_sections' => [
                        ['key' => 'hero', 'layout' => 'fullscreen', 'animation' => 'fade-up'],
                        ['key' => 'couple', 'layout' => 'default', 'animation' => 'fade-up'],
                        ['key' => 'event', 'layout' => 'default', 'animation' => 'fade-up'],
                        ['key' => 'countdown', 'layout' => 'basic', 'animation' => 'fade-up'],
                        ['key' => 'story', 'layout' => 'default', 'animation' => 'fade-up'],
                        ['key' => 'gallery', 'layout' => 'grid', 'animation' => 'fade-up'],
                        ['key' => 'video', 'layout' => 'default', 'animation' => 'fade-up'],
                        ['key' => 'rsvp', 'layout' => 'inline', 'animation' => 'fade-up'],
                        ['key' => 'wishes', 'layout' => 'card', 'animation' => 'fade-up'],
                        ['key' => 'gift', 'layout' => 'bank', 'animation' => 'fade-up'],
                        ['key' => 'maps', 'layout' => 'default', 'animation' => 'fade-up'],
                        ['key' => 'footer', 'layout' => 'minimal', 'animation' => 'fade-up'],
                    ],
                ]),
            ],
        ];

        foreach ($templates as $data) {
            Template::updateOrCreate(
                ['slug' => $data['slug']],
                array_merge($data, [
                    'user_id' => 2,
                    'revenue_sharing_enabled' => true,
                ])
            );
        }

        $this->command->info('4 MVP templates seeded successfully!');
    }
}
