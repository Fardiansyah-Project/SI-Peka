<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class AuthenticatedSessionControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_user_can_view_login_form(): void
    {
        $response = $this->get(route('login'));

        $response->assertOk();
    }

    public function test_authenticated_user_visiting_login_is_redirected_to_admin_ktm(): void
    {
        $this->actingAs(User::factory()->make());

        $response = $this->get(route('login'));

        $response->assertRedirect(route('admin.ktm.index'));
    }

    public function test_successful_login_records_last_login_timestamp(): void
    {
        $frozenNow = Carbon::create(2026, 12, 18, 10, 15, 0);
        $this->travelTo($frozenNow);

        $user = User::factory()->create([
            'email' => 'admin@example.com',
            'password' => 'password',
            'last_login_at' => null,
        ]);

        $response = $this->post(route('login.store'), [
            'email' => 'admin@example.com',
            'password' => 'password',
        ]);

        $response->assertRedirect(route('admin.ktm.index'));
        $this->assertAuthenticatedAs($user);
        $this->assertSame(
            $frozenNow->toDateTimeString(),
            $user->fresh()->last_login_at?->toDateTimeString(),
        );
    }

    public function test_failed_login_does_not_update_last_login_timestamp(): void
    {
        $user = User::factory()->create([
            'email' => 'admin@example.com',
            'password' => 'password',
            'last_login_at' => null,
        ]);

        $response = $this->from(route('login'))->post(route('login.store'), [
            'email' => 'admin@example.com',
            'password' => 'wrong-password',
        ]);

        $response->assertRedirect(route('login'));
        $this->assertGuest();
        $this->assertNull($user->fresh()->last_login_at);
    }
}
