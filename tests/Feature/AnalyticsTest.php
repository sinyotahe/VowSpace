<?php

namespace Tests\Feature;

use App\Models\Invitation;
use App\Models\PageVisit;
use App\Models\Template;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AnalyticsTest extends TestCase
{
    use RefreshDatabase;

    private User $user;
    private Invitation $invitation;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(\Database\Seeders\TemplateSeeder::class);

        $this->user = User::factory()->create();
        $this->invitation = Invitation::create([
            'user_id' => $this->user->id,
            'template_id' => Template::first()->id,
            'slug' => 'analytics-test',
            'bride_name' => 'Jane',
            'groom_name' => 'John',
            'status' => 'published',
        ]);
    }

    public function test_user_can_view_analytics()
    {
        PageVisit::create([
            'invitation_id' => $this->invitation->id,
            'visitor_ip' => '127.0.0.1',
            'device_type' => 'desktop',
            'referrer' => 'direct',
            'visited_at' => now(),
        ]);

        $response = $this->actingAs($this->user)
            ->get(route('analytics.index', $this->invitation));

        $response->assertStatus(200);
        $response->assertSee('1');
    }

    public function test_analytics_shows_device_breakdown()
    {
        PageVisit::insert([
            [
                'invitation_id' => $this->invitation->id,
                'visitor_ip' => '1.1.1.1',
                'device_type' => 'mobile',
                'visited_at' => now(),
            ],
            [
                'invitation_id' => $this->invitation->id,
                'visitor_ip' => '2.2.2.2',
                'device_type' => 'desktop',
                'visited_at' => now(),
            ],
            [
                'invitation_id' => $this->invitation->id,
                'visitor_ip' => '3.3.3.3',
                'device_type' => 'mobile',
                'visited_at' => now(),
            ],
        ]);

        $response = $this->actingAs($this->user)
            ->get(route('analytics.index', $this->invitation));

        $response->assertStatus(200);
    }

    public function test_other_user_cannot_access_analytics()
    {
        $other = User::factory()->create();

        $this->actingAs($other)
            ->get(route('analytics.index', $this->invitation))
            ->assertStatus(404);
    }

    public function test_guest_cannot_access_analytics()
    {
        $this->get(route('analytics.index', $this->invitation))
            ->assertRedirect('/login');
    }
}
