<?php

namespace Tests\Feature;

use App\Models\Invitation;
use App\Models\Template;
use App\Models\User;
use App\Models\Wish;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WishTest extends TestCase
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
            'slug' => 'wish-test',
            'bride_name' => 'Jane',
            'groom_name' => 'John',
            'status' => 'published',
        ]);
    }

    public function test_user_can_view_wishes()
    {
        Wish::create([
            'invitation_id' => $this->invitation->id,
            'name' => 'Well wisher',
            'message' => 'Congrats!',
            'is_approved' => true,
        ]);

        $response = $this->actingAs($this->user)
            ->get(route('wishes.index', $this->invitation));

        $response->assertStatus(200);
        $response->assertSee('Well wisher');
    }

    public function test_user_can_approve_wish()
    {
        $wish = Wish::create([
            'invitation_id' => $this->invitation->id,
            'name' => 'Guest',
            'message' => 'Happy wedding!',
            'is_approved' => false,
        ]);

        $response = $this->actingAs($this->user)
            ->put(route('wishes.approve', [$this->invitation, $wish]));

        $response->assertSessionHas('success');
        $this->assertTrue($wish->fresh()->is_approved);
    }

    public function test_user_can_unapprove_wish()
    {
        $wish = Wish::create([
            'invitation_id' => $this->invitation->id,
            'name' => 'Guest',
            'message' => 'Congrats!',
            'is_approved' => true,
        ]);

        $this->actingAs($this->user)
            ->put(route('wishes.approve', [$this->invitation, $wish]));

        $this->assertFalse($wish->fresh()->is_approved);
    }

    public function test_user_can_delete_wish()
    {
        $wish = Wish::create([
            'invitation_id' => $this->invitation->id,
            'name' => 'Delete me',
            'message' => 'Bye',
            'is_approved' => false,
        ]);

        $response = $this->actingAs($this->user)
            ->delete(route('wishes.destroy', [$this->invitation, $wish]));

        $response->assertSessionHas('success');
        $this->assertDatabaseMissing('wishes', ['id' => $wish->id]);
    }

    public function test_other_user_cannot_access_wishes()
    {
        $other = User::factory()->create();

        $this->actingAs($other)
            ->get(route('wishes.index', $this->invitation))
            ->assertStatus(404);
    }

    public function test_public_can_submit_wish()
    {
        $response = $this->post(route('invitations.wishes', $this->invitation), [
            'name' => 'Public Well wisher',
            'message' => 'Best wishes!',
            'emoji' => '🎉',
        ]);

        $response->assertSessionHas('success');
        $this->assertDatabaseHas('wishes', [
            'name' => 'Public Well wisher',
            'invitation_id' => $this->invitation->id,
            'is_approved' => false,
        ]);
    }

    public function test_public_wish_honeypot_works()
    {
        $response = $this->post(route('invitations.wishes', $this->invitation), [
            'name' => 'Bot',
            'message' => 'Spam',
            'website' => 'spam.com',
        ]);

        $response->assertSessionHas('success');
        $this->assertDatabaseMissing('wishes', ['name' => 'Bot']);
    }
}
