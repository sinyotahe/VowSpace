<?php

namespace Tests\Feature;

use App\Models\Subscription;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SubscriptionTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::factory()->create();
    }

    public function test_user_can_view_plans()
    {
        $response = $this->actingAs($this->user)
            ->get(route('subscription.plans'));

        $response->assertStatus(200);
        $response->assertSee('Basic');
        $response->assertSee('Premium');
        $response->assertSee('Exclusive');
    }

    public function test_user_can_update_plan()
    {
        $response = $this->actingAs($this->user)
            ->post(route('subscription.update'), [
                'plan' => 'premium',
            ]);

        $response->assertSessionHas('success');
        $this->assertDatabaseHas('subscriptions', [
            'user_id' => $this->user->id,
            'plan' => 'premium',
            'status' => 'active',
        ]);
    }

    public function test_current_plan_is_displayed()
    {
        Subscription::create([
            'user_id' => $this->user->id,
            'plan' => 'exclusive',
            'status' => 'active',
            'started_at' => now(),
            'expires_at' => now()->addMonth(),
        ]);

        $response = $this->actingAs($this->user)
            ->get(route('subscription.plans'));

        $response->assertStatus(200);
    }

    public function test_guest_cannot_view_plans()
    {
        $this->get(route('subscription.plans'))
            ->assertRedirect('/login');
    }

    public function test_plan_validation()
    {
        $response = $this->actingAs($this->user)
            ->post(route('subscription.update'), [
                'plan' => 'invalid-plan',
            ]);

        $response->assertSessionHasErrors('plan');
    }
}
