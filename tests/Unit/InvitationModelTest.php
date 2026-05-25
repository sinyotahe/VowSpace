<?php

namespace Tests\Unit;

use App\Models\Invitation;
use App\Models\Template;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InvitationModelTest extends TestCase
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

    public function test_invitation_has_user_relationship()
    {
        $invitation = Invitation::create([
            'user_id' => $this->user->id,
            'template_id' => $this->template->id,
            'slug' => 'rel-test',
            'bride_name' => 'Jane',
            'groom_name' => 'John',
            'status' => 'draft',
        ]);

        $this->assertInstanceOf(User::class, $invitation->user);
        $this->assertEquals($this->user->id, $invitation->user->id);
    }

    public function test_invitation_has_template_relationship()
    {
        $invitation = Invitation::create([
            'user_id' => $this->user->id,
            'template_id' => $this->template->id,
            'slug' => 'rel-template-test',
            'bride_name' => 'Jane',
            'groom_name' => 'John',
            'status' => 'draft',
        ]);

        $this->assertInstanceOf(Template::class, $invitation->template);
    }

    public function test_invitation_uses_soft_deletes()
    {
        $invitation = Invitation::create([
            'user_id' => $this->user->id,
            'template_id' => $this->template->id,
            'slug' => 'soft-delete-test',
            'bride_name' => 'Jane',
            'groom_name' => 'John',
            'status' => 'draft',
        ]);

        $invitation->delete();

        $this->assertSoftDeleted($invitation);
        $this->assertNotNull($invitation->fresh()->deleted_at);
    }

    public function test_invitation_casts_dates()
    {
        $invitation = Invitation::create([
            'user_id' => $this->user->id,
            'template_id' => $this->template->id,
            'slug' => 'cast-test',
            'bride_name' => 'Jane',
            'groom_name' => 'John',
            'wedding_date' => '2026-12-25',
            'status' => 'draft',
        ]);

        $this->assertInstanceOf(\Illuminate\Support\Carbon::class, $invitation->wedding_date);
    }

    public function test_invitation_has_default_status()
    {
        $invitation = Invitation::create([
            'user_id' => $this->user->id,
            'template_id' => $this->template->id,
            'slug' => 'status-test',
            'bride_name' => 'Jane',
            'groom_name' => 'John',
            'status' => 'draft',
        ]);

        $this->assertEquals('draft', $invitation->status);
    }
}
