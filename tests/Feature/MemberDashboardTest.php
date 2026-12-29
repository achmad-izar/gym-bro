<?php

namespace Tests\Feature;

use App\Models\Equipment;
use App\Models\GymCheckIn;
use App\Models\GymZone;
use App\Models\User;
use Database\Seeders\GymFacilitySeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Tests\TestCase;

class MemberDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_member_dashboard_displays_database_membership_equipment_and_occupancy(): void
    {
        $user = User::factory()->create([
            'membership_type' => 'SILVER 3 BULAN',
            'membership_status' => 'Aktif',
            'total_sessions' => 7,
        ]);
        $zone = GymZone::query()->create([
            'name' => 'Zona Data',
            'slug' => 'zona-data',
            'max_capacity' => 8,
            'is_active' => true,
        ]);
        Equipment::query()->create([
            'gym_zone_id' => $zone->getKey(),
            'name' => 'Alat Database',
            'code' => 'DB-01',
            'queue_limit' => 4,
            'estimated_duration_minutes' => 15,
            'is_active' => true,
        ]);
        GymCheckIn::query()->create([
            'user_id' => $user->getKey(),
            'gym_zone_id' => $zone->getKey(),
            'checked_in_at' => now(),
        ]);

        $response = $this->actingAs($user)->get(route('dashboard'));

        $response->assertOk()
            ->assertViewIs('dashboard')
            ->assertSee(route('member.ai'))
            ->assertSee('SILVER 3 BULAN')
            ->assertSee('Alat Database')
            ->assertSee('1/8')
            ->assertSee('7');
    }

    public function test_guest_is_redirected_to_login_from_member_dashboard(): void
    {
        $this->get(route('dashboard'))
            ->assertRedirect(route('login'));
    }

    public function test_gym_facility_seeder_is_repeatable(): void
    {
        Artisan::call('db:seed', ['--class' => GymFacilitySeeder::class]);
        Artisan::call('db:seed', ['--class' => GymFacilitySeeder::class]);

        $this->assertDatabaseCount('gym_zones', 3);
        $this->assertDatabaseCount('equipment', 4);
    }
}
