<?php

namespace Tests\Unit;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserModelTest extends TestCase
{
    use RefreshDatabase;

    public function test_generate_unique_subdomain_from_name()
    {
        $subdomain = User::generateUniqueSubdomain('John Doe');

        $this->assertEquals('john-doe', $subdomain);
    }

    public function test_generate_unique_subdomain_handles_collision()
    {
        User::factory()->create(['subdomain' => 'john-doe']);

        $subdomain = User::generateUniqueSubdomain('John Doe');

        $this->assertEquals('john-doe1', $subdomain);
    }

    public function test_generate_unique_subdomain_multiple_collisions()
    {
        User::factory()->create(['subdomain' => 'jane']);
        User::factory()->create(['subdomain' => 'jane1']);
        User::factory()->create(['subdomain' => 'jane2']);

        $subdomain = User::generateUniqueSubdomain('Jane');

        $this->assertEquals('jane3', $subdomain);
    }

    public function test_generate_unique_subdomain_handles_special_chars()
    {
        $subdomain = User::generateUniqueSubdomain('Álvaro García');

        $this->assertEquals('alvaro-garcia', $subdomain);
    }

    public function test_registration_assigns_subdomain()
    {
        $response = $this->post('/register', [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        $response->assertRedirect(route('dashboard', absolute: false));

        $this->assertDatabaseHas('users', [
            'email' => 'test@example.com',
            'subdomain' => 'test-user',
        ]);
    }
}
