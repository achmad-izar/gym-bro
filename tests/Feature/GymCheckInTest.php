<?php

namespace Tests\Feature;

use App\Models\GymCheckIn;
use App\Models\GymZone;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GymCheckInTest extends TestCase
{
    use RefreshDatabase;

    public function test_member_can_check_in_and_check_out_with_a_completed_session_recorded(): void
    {
        $user = User::factory()->create();
        $zone = GymZone::query()->create([
            'name' => 'Free Weights',
            'slug' => 'free-weights',
            'max_capacity' => 5,
            'is_active' => true,
        ]);

        $this->actingAs($user)
            ->post(route('member.check-ins.store'), ['gym_zone_id' => $zone->getKey()])
            ->assertRedirect(route('dashboard'))
            ->assertSessionHas('status', 'check-in-created');

        $checkIn = GymCheckIn::query()->where('user_id', $user->getKey())->sole();
        $this->assertNull($checkIn->checked_out_at);

        $this->delete(route('member.check-ins.destroy'))
            ->assertRedirect(route('dashboard'))
            ->assertSessionHas('status', 'check-out-completed');

        $this->assertNotNull($checkIn->fresh()->checked_out_at);
        $this->assertSame(1, $user->fresh()->total_sessions);
    }

    public function test_member_cannot_check_in_when_the_selected_zone_is_full(): void
    {
        $member = User::factory()->create();
        $user = User::factory()->create();
        $zone = GymZone::query()->create([
            'name' => 'Cardio',
            'slug' => 'cardio',
            'max_capacity' => 1,
            'is_active' => true,
        ]);
        GymCheckIn::query()->create([
            'user_id' => $member->getKey(),
            'gym_zone_id' => $zone->getKey(),
            'checked_in_at' => now(),
        ]);

        $this->actingAs($user)
            ->post(route('member.check-ins.store'), ['gym_zone_id' => $zone->getKey()])
            ->assertSessionHasErrors([
                'gym_zone_id' => 'Zona ini sudah mencapai kapasitas maksimum.',
            ]);

        $this->assertDatabaseCount('gym_check_ins', 1);
    }
}
