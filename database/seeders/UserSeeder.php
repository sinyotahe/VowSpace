<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Admin
        User::create([
            'name' => 'Admin VowSpace',
            'email' => 'admin@vowspace.com',
            'is_admin' => true,
            'role' => 'admin',
            'password' => bcrypt('password'),
            'email_verified_at' => now(),
        ]);

        // Customers
        $customers = [
            ['name' => 'Budi Santoso', 'email' => 'budi@example.com'],
            ['name' => 'Citra Dewi', 'email' => 'citra@example.com'],
            ['name' => 'Dimas Putra', 'email' => 'dimas@example.com'],
        ];

        foreach ($customers as $data) {
            $user = User::create([
                ...$data,
                'is_admin' => false,
                'role' => 'user',
                'password' => bcrypt('password'),
                'email_verified_at' => now(),
            ]);

            // Subscription basic untuk setiap user
            $user->subscription()->create([
                'plan' => 'basic',
                'status' => 'active',
                'started_at' => now(),
            ]);

            // Sample invitation untuk Budi
            if ($data['name'] === 'Budi Santoso') {
                $invitation = $user->invitations()->create([
                    'template_id' => 1,
                    'slug' => 'budi-anna',
                    'groom_name' => 'Budi Santoso',
                    'bride_name' => 'Anna Putri',
                    'wedding_date' => '2026-06-15',
                    'wedding_time' => '08:00',
                    'venue_name' => 'Gedung Serbaguna',
                    'venue_address' => 'Jl. Merdeka No. 123, Jakarta',
                    'status' => 'published',
                    'theme_color' => 'rose',
                ]);

                // Tamu sample
                $guests = [
                    ['name' => 'Agus Wijaya', 'group' => 'Keluarga', 'phone' => '081234567890'],
                    ['name' => 'Bella Putri', 'group' => 'Sahabat', 'phone' => '081234567891'],
                    ['name' => 'Citra Dewi', 'group' => 'Teman Kantor', 'phone' => '081234567892'],
                    ['name' => 'Doni Prasetyo', 'group' => 'Sahabat', 'phone' => '081234567893'],
                    ['name' => 'Eka Firmansyah', 'group' => 'Tetangga', 'phone' => '081234567894'],
                ];

                foreach ($guests as $guestData) {
                    $invitation->guests()->create($guestData);
                }

                // Default 12 sections
                $keys = ['hero', 'couple', 'event', 'countdown', 'story', 'gallery', 'video', 'rsvp', 'wishes', 'gift', 'maps', 'footer'];
                foreach ($keys as $i => $key) {
                    $invitation->sections()->create([
                        'section_key' => $key,
                        'is_enabled' => true,
                        'sort_order' => $i,
                    ]);
                }

                $this->command->info("Sample invitation created for Budi Santoso");
            }
        }

        $this->command->info("Users seeded: 1 admin + 3 customers");
    }
}
