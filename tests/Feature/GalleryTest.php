<?php

namespace Tests\Feature;

use App\Models\Gallery;
use App\Models\Invitation;
use App\Models\Template;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class GalleryTest extends TestCase
{
    use RefreshDatabase;

    private User $user;
    private Invitation $invitation;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');

        $this->seed(\Database\Seeders\TemplateSeeder::class);

        $this->user = User::factory()->create();
        $this->invitation = Invitation::create([
            'user_id' => $this->user->id,
            'template_id' => Template::first()->id,
            'slug' => 'gallery-test',
            'bride_name' => 'Jane',
            'groom_name' => 'John',
            'status' => 'published',
        ]);
    }

    public function test_user_can_view_gallery()
    {
        Gallery::create([
            'invitation_id' => $this->invitation->id,
            'type' => 'photo',
            'path' => 'test.jpg',
            'sort_order' => 1,
        ]);

        $response = $this->actingAs($this->user)
            ->get(route('galleries.index', $this->invitation));

        $response->assertStatus(200);
    }

    public function test_user_can_upload_images()
    {
        $file = UploadedFile::fake()->create('wedding.jpg', 100, 'image/jpeg');

        $response = $this->actingAs($this->user)
            ->post(route('galleries.store', $this->invitation), [
                'files' => [$file],
            ]);

        $response->assertSessionHas('success');
        $this->assertDatabaseHas('galleries', [
            'invitation_id' => $this->invitation->id,
            'type' => 'photo',
        ]);
    }

    public function test_user_can_delete_gallery_image()
    {
        $gallery = Gallery::create([
            'invitation_id' => $this->invitation->id,
            'type' => 'photo',
            'path' => 'delete-me.jpg',
            'sort_order' => 1,
        ]);

        $response = $this->actingAs($this->user)
            ->delete(route('galleries.destroy', [$this->invitation, $gallery]));

        $response->assertSessionHas('success');
        $this->assertDatabaseMissing('galleries', ['id' => $gallery->id]);
    }

    public function test_other_user_cannot_access_gallery()
    {
        $other = User::factory()->create();

        $this->actingAs($other)
            ->get(route('galleries.index', $this->invitation))
            ->assertStatus(404);
    }

    public function test_image_upload_validation()
    {
        $response = $this->actingAs($this->user)
            ->post(route('galleries.store', $this->invitation), [
                'files' => [UploadedFile::fake()->create('doc.pdf', 100)],
            ]);

        $response->assertSessionHasErrors('files.0');
    }
}
