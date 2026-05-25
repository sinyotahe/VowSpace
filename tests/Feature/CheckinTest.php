<?php

namespace Tests\Feature;

use App\Models\Checkin;
use App\Models\Invitation;
use App\Models\Template;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CheckinTest extends TestCase
{
    use RefreshDatabase;

    private User $user;
    private Invitation $invitation;
    private Invitation $unpublished;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(\Database\Seeders\TemplateSeeder::class);

        $template = Template::first();
        $this->user = User::factory()->create();

        $this->invitation = Invitation::create([
            'user_id' => $this->user->id,
            'template_id' => $template->id,
            'slug' => 'checkin-test',
            'bride_name' => 'Jane',
            'groom_name' => 'John',
            'status' => 'published',
        ]);

        $this->unpublished = Invitation::create([
            'user_id' => $this->user->id,
            'template_id' => $template->id,
            'slug' => 'checkin-draft',
            'bride_name' => 'Draft',
            'groom_name' => 'Draft',
            'status' => 'draft',
        ]);
    }

    public function test_admin_can_view_checkins()
    {
        Checkin::create([
            'invitation_id' => $this->invitation->id,
            'guest_name' => 'Checked Guest',
            'checked_in_at' => now(),
        ]);

        $response = $this->actingAs($this->user)
            ->get(route('checkins.index', $this->invitation));

        $response->assertStatus(200);
        $response->assertSee('Checked Guest');
    }

    public function test_public_can_check_in()
    {
        $response = $this->post(route('checkins.public.store', $this->invitation), [
            'guest_name' => 'Walk In Guest',
            'phone' => '08123456789',
        ]);

        $response->assertStatus(200);
        $response->assertJson([
            'message' => 'Terima kasih, Walk In Guest! Check-in berhasil.',
        ]);

        $this->assertDatabaseHas('checkins', [
            'invitation_id' => $this->invitation->id,
            'guest_name' => 'Walk In Guest',
        ]);
    }

    public function test_public_checkin_rejects_duplicate_name()
    {
        Checkin::create([
            'invitation_id' => $this->invitation->id,
            'guest_name' => 'Already In',
            'checked_in_at' => now(),
        ]);

        $response = $this->postJson(route('checkins.public.store', $this->invitation), [
            'guest_name' => 'Already In',
        ]);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors('guest_name');
    }

    public function test_unpublished_invitation_returns_404()
    {
        $this->get(route('checkins.public', $this->unpublished))
            ->assertStatus(404);

        $this->post(route('checkins.public.store', $this->unpublished), [
            'guest_name' => 'Test',
        ])->assertStatus(404);
    }

    public function test_other_user_cannot_view_checkins()
    {
        $other = User::factory()->create();

        $this->actingAs($other)
            ->get(route('checkins.index', $this->invitation))
            ->assertStatus(404);
    }
}
