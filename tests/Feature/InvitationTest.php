<?php

namespace Tests\Feature;

use App\Models\Invitation;
use App\Models\Subscription;
use App\Models\Template;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InvitationTest extends TestCase
{
    use RefreshDatabase;

    private User $user;
    private Template $template;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(\Database\Seeders\TemplateSeeder::class);

        $this->user = User::factory()->create();
        $this->template = Template::first();
    }

    public function test_guest_cannot_access_invitations()
    {
        $this->get(route('invitations.index'))->assertRedirect('/login');
        $this->get(route('invitations.create'))->assertRedirect('/login');
        $this->post(route('invitations.store'), [])->assertRedirect('/login');
    }

    public function test_user_can_view_invitations_list()
    {
        Invitation::create([
            'user_id' => $this->user->id,
            'template_id' => $this->template->id,
            'slug' => 'test-invitation',
            'bride_name' => 'Jane',
            'groom_name' => 'John',
            'status' => 'draft',
        ]);

        $response = $this->actingAs($this->user)
            ->get(route('invitations.index'));

        $response->assertStatus(200);
        $response->assertSee('John');
        $response->assertSee('Jane');
    }

    public function test_user_can_create_invitation()
    {
        $response = $this->actingAs($this->user)
            ->post(route('invitations.store'), [
                'template_id' => $this->template->id,
                'bride_name' => 'Jane Doe',
                'groom_name' => 'John Doe',
                'wedding_date' => '2026-12-25',
                'wedding_time' => '10:00',
                'venue_name' => 'Grand Hall',
                'venue_address' => '123 Main St',
            ]);

        $response->assertSessionHas('success');
        $this->assertDatabaseHas('invitations', [
            'bride_name' => 'Jane Doe',
            'groom_name' => 'John Doe',
        ]);
        $this->assertDatabaseHas('invitation_sections', [
            'invitation_id' => Invitation::first()->id,
        ]);
    }

    public function test_user_can_view_edit_form()
    {
        $invitation = Invitation::create([
            'user_id' => $this->user->id,
            'template_id' => $this->template->id,
            'slug' => 'test-edit',
            'bride_name' => 'Jane',
            'groom_name' => 'John',
            'status' => 'draft',
        ]);

        $response = $this->actingAs($this->user)
            ->get(route('invitations.edit', $invitation));

        $response->assertStatus(200);
        $response->assertSee('Jane');
        $response->assertSee('John');
    }

    public function test_user_can_update_invitation()
    {
        $invitation = Invitation::create([
            'user_id' => $this->user->id,
            'template_id' => $this->template->id,
            'slug' => 'test-update',
            'bride_name' => 'Jane',
            'groom_name' => 'John',
            'status' => 'draft',
        ]);

        $response = $this->actingAs($this->user)
            ->put(route('invitations.update', $invitation), [
                'bride_name' => 'Jane Updated',
                'groom_name' => 'John Updated',
                'template_id' => $this->template->id,
            ]);

        $response->assertSessionHas('success');
        $this->assertDatabaseHas('invitations', [
            'id' => $invitation->id,
            'bride_name' => 'Jane Updated',
        ]);
    }

    public function test_user_can_publish_invitation()
    {
        $invitation = Invitation::create([
            'user_id' => $this->user->id,
            'template_id' => $this->template->id,
            'slug' => 'test-publish',
            'bride_name' => 'Jane',
            'groom_name' => 'John',
            'status' => 'draft',
        ]);

        $response = $this->actingAs($this->user)
            ->put(route('invitations.publish', $invitation));

        $response->assertSessionHas('success');
        $this->assertEquals('published', $invitation->fresh()->status);
    }

    public function test_user_can_delete_invitation()
    {
        $invitation = Invitation::create([
            'user_id' => $this->user->id,
            'template_id' => $this->template->id,
            'slug' => 'test-delete',
            'bride_name' => 'Jane',
            'groom_name' => 'John',
            'status' => 'draft',
        ]);

        $response = $this->actingAs($this->user)
            ->delete(route('invitations.destroy', $invitation));

        $response->assertSessionHas('success');
        $this->assertSoftDeleted($invitation);
    }

    public function test_other_user_cannot_access_invitation()
    {
        $other = User::factory()->create();
        $invitation = Invitation::create([
            'user_id' => $this->user->id,
            'template_id' => $this->template->id,
            'slug' => 'test-other',
            'bride_name' => 'Jane',
            'groom_name' => 'John',
            'status' => 'draft',
        ]);

        $this->actingAs($other)
            ->get(route('invitations.edit', $invitation))
            ->assertStatus(404);

        $this->actingAs($other)
            ->put(route('invitations.update', $invitation), [
                'bride_name' => 'Hacked',
                'groom_name' => 'Hacked',
                'template_id' => $this->template->id,
            ])->assertStatus(404);

        $this->actingAs($other)
            ->delete(route('invitations.destroy', $invitation))
            ->assertStatus(404);
    }

    public function test_premium_template_requires_subscription()
    {
        $premiumTemplate = Template::where('is_premium', true)->first();

        $response = $this->actingAs($this->user)
            ->from(route('invitations.create'))
            ->post(route('invitations.store'), [
                'template_id' => $premiumTemplate->id,
                'bride_name' => 'Jane',
                'groom_name' => 'John',
            ]);

        $response->assertSessionHasErrors('template_id');
    }

    public function test_premium_template_allowed_with_subscription()
    {
        $premiumTemplate = Template::where('is_premium', true)->first();

        Subscription::create([
            'user_id' => $this->user->id,
            'plan' => 'premium',
            'status' => 'active',
            'started_at' => now(),
            'expires_at' => now()->addMonth(),
        ]);

        $response = $this->actingAs($this->user)
            ->post(route('invitations.store'), [
                'template_id' => $premiumTemplate->id,
                'bride_name' => 'Jane',
                'groom_name' => 'John',
            ]);

        $response->assertSessionHas('success');
    }

    public function test_public_show_returns_404_for_unpublished()
    {
        $invitation = Invitation::create([
            'user_id' => $this->user->id,
            'template_id' => $this->template->id,
            'slug' => 'unpublished-test',
            'bride_name' => 'Jane',
            'groom_name' => 'John',
            'status' => 'draft',
        ]);

        $this->get(route('invitations.show', $invitation))
            ->assertStatus(404);
    }

    public function test_public_show_displays_published_invitation()
    {
        $invitation = Invitation::create([
            'user_id' => $this->user->id,
            'template_id' => $this->template->id,
            'slug' => 'published-test',
            'bride_name' => 'Jane',
            'groom_name' => 'John',
            'status' => 'published',
        ]);

        $invitation->sections()->create([
            'section_key' => 'hero',
            'is_enabled' => true,
            'sort_order' => 0,
            'content' => [],
        ]);

        $response = $this->get(route('invitations.show', $invitation));

        $response->assertStatus(200);
        $response->assertSee('Jane');
        $response->assertSee('John');

        $this->assertDatabaseHas('page_visits', [
            'invitation_id' => $invitation->id,
        ]);
    }
}
