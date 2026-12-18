<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class UserControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_cannot_access_user_management_routes(): void
    {
        $user = User::factory()->create();

        $this->get(route('admin.users.index'))->assertRedirect(route('login'));
        $this->get(route('admin.users.create'))->assertRedirect(route('login'));
        $this->post(route('admin.users.store'), [])->assertRedirect(route('login'));
        $this->get(route('admin.users.edit', $user))->assertRedirect(route('login'));
        $this->put(route('admin.users.update', $user), [])->assertRedirect(route('login'));
        $this->delete(route('admin.users.destroy', $user))->assertRedirect(route('login'));
    }

    public function test_authenticated_user_can_list_and_search_users_and_sees_self_delete_protection_in_ui(): void
    {
        $authUser = User::factory()->create([
            'name' => 'Admin Utama',
            'email' => 'admin@example.com',
            'last_login_at' => '2026-12-18 09:30:00',
        ]);
        $otherUser = User::factory()->create([
            'name' => 'Staf Akademik',
            'email' => 'staf@example.com',
            'last_login_at' => null,
        ]);

        $response = $this->actingAs($authUser)->get(route('admin.users.index'));

        $response->assertOk()
            ->assertSeeText('Admin Utama')
            ->assertSeeText('Akun Anda')
            ->assertSeeText('18 Dec 2026, 09:30')
            ->assertSeeText('Staf Akademik')
            ->assertSeeText('Belum pernah login')
            ->assertSee(route('admin.users.destroy', $otherUser), false)
            ->assertDontSee('action="'.route('admin.users.destroy', $authUser).'"', false);

        $searchResponse = $this->actingAs($authUser)->get(route('admin.users.index', ['q' => 'Staf']));

        $searchResponse->assertOk()
            ->assertSeeText('Staf Akademik')
            ->assertDontSeeText('Admin Utama');
    }

    public function test_authenticated_user_can_create_a_new_user(): void
    {
        $authUser = User::factory()->create();

        $this->actingAs($authUser)
            ->get(route('admin.users.create'))
            ->assertOk();

        $response = $this->actingAs($authUser)->post(route('admin.users.store'), [
            'name' => '  Operator Baru  ',
            'email' => 'Operator@Example.com',
            'password' => 'secret1234',
            'password_confirmation' => 'secret1234',
        ]);

        $response->assertRedirect(route('admin.users.index'))
            ->assertSessionHas('success');

        $created = User::where('email', 'operator@example.com')->first();
        $this->assertNotNull($created);
        $this->assertSame('Operator Baru', $created->name);
        $this->assertTrue(Hash::check('secret1234', $created->password));
    }

    public function test_creating_user_validates_input(): void
    {
        $authUser = User::factory()->create(['email' => 'used@example.com']);

        $response = $this->actingAs($authUser)
            ->from(route('admin.users.create'))
            ->post(route('admin.users.store'), [
                'name' => '',
                'email' => 'used@example.com',
                'password' => 'short',
                'password_confirmation' => 'different',
            ]);

        $response->assertRedirect(route('admin.users.create'))
            ->assertSessionHasErrors(['name', 'email', 'password']);
    }

    public function test_authenticated_user_can_update_user_with_or_without_changing_password(): void
    {
        $authUser = User::factory()->create();
        $target = User::factory()->create([
            'name' => 'Nama Lama',
            'email' => 'lama@example.com',
            'password' => 'oldpassword',
        ]);
        $originalHash = $target->password;

        $this->actingAs($authUser)
            ->get(route('admin.users.edit', $target))
            ->assertOk()
            ->assertSeeText('Nama Lama');

        $updateWithoutPassword = $this->actingAs($authUser)->put(route('admin.users.update', $target), [
            'name' => 'Nama Baru',
            'email' => 'lama@example.com',
            'password' => '',
            'password_confirmation' => '',
        ]);

        $updateWithoutPassword->assertRedirect(route('admin.users.index'))
            ->assertSessionHas('success');

        $target->refresh();
        $this->assertSame('Nama Baru', $target->name);
        $this->assertSame($originalHash, $target->password);

        $updateWithPassword = $this->actingAs($authUser)->put(route('admin.users.update', $target), [
            'name' => 'Nama Baru Lagi',
            'email' => 'baru@example.com',
            'password' => 'newsecret123',
            'password_confirmation' => 'newsecret123',
        ]);

        $updateWithPassword->assertRedirect(route('admin.users.index'))
            ->assertSessionHas('success');

        $target->refresh();
        $this->assertSame('Nama Baru Lagi', $target->name);
        $this->assertSame('baru@example.com', $target->email);
        $this->assertTrue(Hash::check('newsecret123', $target->password));
    }

    public function test_authenticated_user_can_delete_another_user(): void
    {
        $authUser = User::factory()->create();
        $otherUser = User::factory()->create();

        $response = $this->actingAs($authUser)->delete(route('admin.users.destroy', $otherUser));

        $response->assertRedirect(route('admin.users.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('users', ['id' => $otherUser->id]);
    }

    public function test_authenticated_user_cannot_delete_their_own_account(): void
    {
        $authUser = User::factory()->create();

        $webResponse = $this->actingAs($authUser)->delete(route('admin.users.destroy', $authUser));

        $webResponse->assertRedirect(route('admin.users.index'))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('users', ['id' => $authUser->id]);

        $jsonResponse = $this->actingAs($authUser)->deleteJson(route('admin.users.destroy', $authUser));

        $jsonResponse->assertForbidden();
        $this->assertDatabaseHas('users', ['id' => $authUser->id]);
    }
}
