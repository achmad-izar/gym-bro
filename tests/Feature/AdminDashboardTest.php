<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_view_database_dashboard_and_member_listing(): void
    {
        $admin = User::factory()->create(['name' => 'Gym Admin']);
        $admin->forceFill(['role' => 'admin'])->save();
        $member = User::factory()->create([
            'name' => 'Database Member',
            'membership_status' => 'Aktif',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertViewIs('admin.dashboard')
            ->assertSee('Database Member')
            ->assertSee('Membership Aktif');

        $this->get(route('admin.members.index'))
            ->assertOk()
            ->assertViewIs('admin.members.index')
            ->assertSee('Database Member')
            ->assertSee($member->member_id);
    }

    public function test_admin_login_from_secure_login_redirects_to_admin_dashboard(): void
    {
        $admin = User::factory()->create();
        $admin->forceFill(['role' => 'admin'])->save();

        $this->get(route('admin.login'))
            ->assertOk()
            ->assertSee(route('login'));

        $this->withSession(['url.intended' => route('dashboard', absolute: false)])
            ->post(route('login'), [
                'email' => $admin->email,
                'password' => 'password',
            ])
            ->assertRedirect(route('admin.dashboard', absolute: false));
    }

    public function test_member_cannot_access_admin_routes(): void
    {
        $member = User::factory()->create();

        $this->actingAs($member)
            ->get(route('admin.dashboard'))
            ->assertForbidden();
    }

    public function test_member_search_does_not_return_non_member_accounts(): void
    {
        $admin = User::factory()->create();
        $admin->forceFill(['role' => 'admin'])->save();
        User::factory()->create(['name' => 'Searchable Member']);
        $nonMember = User::factory()->create(['email' => 'searchable@example.test']);
        $nonMember->forceFill(['role' => 'user'])->save();

        $this->actingAs($admin)
            ->get(route('admin.members.index', ['search' => 'searchable@example.test']))
            ->assertOk()
            ->assertSee('Tidak ada member yang cocok dengan pencarian.')
            ->assertDontSee($nonMember->name);
    }
}
