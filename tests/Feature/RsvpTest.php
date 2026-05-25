<?php

namespace Tests\Feature;

use App\Models\Invitation;
use App\Models\Rsvp;
use App\Models\Template;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RsvpTest extends TestCase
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
            'slug' => 'rsvp-test',
            'bride_name' => 'Jane',
            'groom_name' => 'John',
            'status' => 'published',
        ]);
    }

    public function test_user_can_view_rsvps()
    {
        Rsvp::create([
            'invitation_id' => $this->invitation->id,
            'name' => 'Attendee',
            'status' => 'attending',
            'guest_count' => 2,
            'responded_at' => now(),
        ]);

        $response = $this->actingAs($this->user)
            ->get(route('rsvps.index', $this->invitation));

        $response->assertStatus(200);
        $response->assertSee('Attendee');
    }

    public function test_user_can_update_rsvp_status()
    {
        $rsvp = Rsvp::create([
            'invitation_id' => $this->invitation->id,
            'name' => 'Maybe',
            'status' => 'pending',
            'guest_count' => 1,
        ]);

        $response = $this->actingAs($this->user)
            ->put(route('rsvps.update', [$this->invitation, $rsvp]), [
                'status' => 'attending',
            ]);

        $response->assertSessionHas('success');
        $this->assertEquals('attending', $rsvp->fresh()->status);
    }

    public function test_other_user_cannot_access_rsvps()
    {
        $other = User::factory()->create();

        $this->actingAs($other)
            ->get(route('rsvps.index', $this->invitation))
            ->assertStatus(404);
    }

    public function test_public_can_submit_rsvp()
    {
        $response = $this->post(route('invitations.rsvp', $this->invitation), [
            'name' => 'Public Guest',
            'phone' => '08123456789',
            'status' => 'attending',
            'guest_count' => 3,
        ]);

        $response->assertSessionHas('success');
        $this->assertDatabaseHas('rsvps', [
            'name' => 'Public Guest',
            'invitation_id' => $this->invitation->id,
            'status' => 'attending',
        ]);
    }

    public function test_public_rsvp_honeypot_works()
    {
        $response = $this->post(route('invitations.rsvp', $this->invitation), [
            'name' => 'Bot',
            'website' => 'spam.com',
            'status' => 'attending',
            'guest_count' => 1,
        ]);

        $response->assertSessionHas('success');
        $this->assertDatabaseMissing('rsvps', ['name' => 'Bot']);
    }

    public function test_public_rsvp_validation()
    {
        $response = $this->post(route('invitations.rsvp', $this->invitation), [
            'name' => '',
            'status' => '',
            'guest_count' => '',
        ]);

        $response->assertSessionHasErrors(['name', 'status', 'guest_count']);
    }
}
