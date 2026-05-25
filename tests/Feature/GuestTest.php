<?php

namespace Tests\Feature;

use App\Models\Guest;
use App\Models\Invitation;
use App\Models\Template;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class GuestTest extends TestCase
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
            'slug' => 'guest-test',
            'bride_name' => 'Jane',
            'groom_name' => 'John',
            'status' => 'published',
        ]);
    }

    public function test_guest_cannot_access_guests()
    {
        $this->get(route('guests.index', $this->invitation))
            ->assertRedirect('/login');
    }

    public function test_user_can_view_guests_list()
    {
        Guest::create([
            'invitation_id' => $this->invitation->id,
            'name' => 'Alice Guest',
            'phone' => '08123456789',
        ]);

        $response = $this->actingAs($this->user)
            ->get(route('guests.index', $this->invitation));

        $response->assertStatus(200);
        $response->assertSee('Alice Guest');
    }

    public function test_user_can_create_guest()
    {
        $response = $this->actingAs($this->user)
            ->post(route('guests.store', $this->invitation), [
                'name' => 'Bob Guest',
                'phone' => '0811111111',
                'email' => 'bob@example.com',
                'group' => 'keluarga',
                'category' => 'saudara',
            ]);

        $response->assertSessionHas('success');
        $this->assertDatabaseHas('guests', [
            'name' => 'Bob Guest',
            'invitation_id' => $this->invitation->id,
        ]);
    }

    public function test_user_can_edit_guest()
    {
        $guest = Guest::create([
            'invitation_id' => $this->invitation->id,
            'name' => 'Charlie',
        ]);

        $response = $this->actingAs($this->user)
            ->get(route('guests.edit', [$this->invitation, $guest]));

        $response->assertStatus(200);
        $response->assertSee('Charlie');
    }

    public function test_user_can_update_guest()
    {
        $guest = Guest::create([
            'invitation_id' => $this->invitation->id,
            'name' => 'Charlie',
        ]);

        $response = $this->actingAs($this->user)
            ->put(route('guests.update', [$this->invitation, $guest]), [
                'name' => 'Charlie Updated',
            ]);

        $response->assertSessionHas('success');
        $this->assertEquals('Charlie Updated', $guest->fresh()->name);
    }

    public function test_user_can_delete_guest()
    {
        $guest = Guest::create([
            'invitation_id' => $this->invitation->id,
            'name' => 'ToDelete',
        ]);

        $response = $this->actingAs($this->user)
            ->delete(route('guests.destroy', [$this->invitation, $guest]));

        $response->assertSessionHas('success');
        $this->assertDatabaseMissing('guests', ['id' => $guest->id]);
    }

    public function test_other_user_cannot_access_guests()
    {
        $other = User::factory()->create();
        $guest = Guest::create([
            'invitation_id' => $this->invitation->id,
            'name' => 'Secret Guest',
        ]);

        $this->actingAs($other)
            ->get(route('guests.index', $this->invitation))
            ->assertStatus(404);

        $this->actingAs($other)
            ->post(route('guests.store', $this->invitation), ['name' => 'Hacked'])
            ->assertStatus(404);

        $this->actingAs($other)
            ->delete(route('guests.destroy', [$this->invitation, $guest]))
            ->assertStatus(404);
    }

    public function test_csv_import_creates_guests()
    {
        $tempFile = tempnam(sys_get_temp_dir(), 'csv');
        file_put_contents($tempFile, "name,phone,email,group,category,notes\nDiana,081111,di@ex.com,keluarga,saudara,note1\nEvan,082222,ev@ex.com,teman,kolega,note2\n");

        $response = $this->actingAs($this->user)
            ->post(route('guests.import.store', $this->invitation), [
                'csv_file' => new UploadedFile($tempFile, 'guests.csv', 'text/csv', null, true),
            ]);

        $response->assertSessionHas('success');
        $this->assertDatabaseHas('guests', ['name' => 'Diana', 'invitation_id' => $this->invitation->id]);
        $this->assertDatabaseHas('guests', ['name' => 'Evan', 'invitation_id' => $this->invitation->id]);

        unlink($tempFile);
    }

    public function test_guest_validation_requires_name()
    {
        $response = $this->actingAs($this->user)
            ->post(route('guests.store', $this->invitation), [
                'name' => '',
            ]);

        $response->assertSessionHasErrors('name');
    }
}
