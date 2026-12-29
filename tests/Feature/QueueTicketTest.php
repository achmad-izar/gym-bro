<?php

namespace Tests\Feature;

use App\Models\Equipment;
use App\Models\GymZone;
use App\Models\QueueTicket;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class QueueTicketTest extends TestCase
{
    use RefreshDatabase;

    public function test_member_can_create_a_queue_ticket_and_view_live_position(): void
    {
        $user = User::factory()->create();
        $otherMember = User::factory()->create();
        $zone = GymZone::query()->create([
            'name' => 'Free Weights',
            'slug' => 'free-weights',
            'max_capacity' => 12,
            'is_active' => true,
        ]);
        $equipment = Equipment::query()->create([
            'gym_zone_id' => $zone->getKey(),
            'name' => 'Power Rack',
            'code' => 'PR-01',
            'queue_limit' => 5,
            'estimated_duration_minutes' => 10,
            'is_active' => true,
        ]);
        QueueTicket::query()->create([
            'user_id' => $otherMember->getKey(),
            'equipment_id' => $equipment->getKey(),
            'queue_date' => today(),
            'ticket_number' => 1,
            'status' => QueueTicket::STATUS_WAITING,
            'queued_at' => now()->subMinute(),
        ]);

        $response = $this->actingAs($user)->post(route('member.queue.store'), [
            'equipment_id' => $equipment->getKey(),
        ]);

        $response->assertRedirect(route('status.antrean'))
            ->assertSessionHas('status', 'queue-created');
        $this->assertDatabaseHas('queue_tickets', [
            'user_id' => $user->getKey(),
            'equipment_id' => $equipment->getKey(),
            'ticket_number' => 2,
            'status' => QueueTicket::STATUS_WAITING,
        ]);

        $this->get(route('status.antrean'))
            ->assertOk()
            ->assertSee(route('member.ai'))
            ->assertSee('PR-01-02')
            ->assertSee('50%');
    }

    public function test_member_cannot_create_a_second_active_queue_ticket(): void
    {
        $user = User::factory()->create();
        $zone = GymZone::query()->create([
            'name' => 'Cardio',
            'slug' => 'cardio',
            'max_capacity' => 10,
            'is_active' => true,
        ]);
        $equipment = Equipment::query()->create([
            'gym_zone_id' => $zone->getKey(),
            'name' => 'Treadmill',
            'code' => 'TM-01',
            'queue_limit' => 5,
            'estimated_duration_minutes' => 20,
            'is_active' => true,
        ]);

        $this->actingAs($user)->post(route('member.queue.store'), [
            'equipment_id' => $equipment->getKey(),
        ])->assertSessionHasNoErrors();

        $this->post(route('member.queue.store'), [
            'equipment_id' => $equipment->getKey(),
        ])->assertSessionHasErrors('equipment_id');

        $this->assertDatabaseCount('queue_tickets', 1);
    }

    public function test_member_can_cancel_only_their_own_waiting_queue_ticket(): void
    {
        $user = User::factory()->create();
        $otherMember = User::factory()->create();
        $zone = GymZone::query()->create([
            'name' => 'Strength',
            'slug' => 'strength',
            'max_capacity' => 10,
            'is_active' => true,
        ]);
        $equipment = Equipment::query()->create([
            'gym_zone_id' => $zone->getKey(),
            'name' => 'Bench Press',
            'code' => 'BP-01',
            'queue_limit' => 5,
            'estimated_duration_minutes' => 10,
            'is_active' => true,
        ]);
        $ownTicket = QueueTicket::query()->create([
            'user_id' => $user->getKey(),
            'equipment_id' => $equipment->getKey(),
            'queue_date' => today(),
            'ticket_number' => 1,
            'status' => QueueTicket::STATUS_WAITING,
            'queued_at' => now(),
        ]);
        $otherTicket = QueueTicket::query()->create([
            'user_id' => $otherMember->getKey(),
            'equipment_id' => $equipment->getKey(),
            'queue_date' => today(),
            'ticket_number' => 2,
            'status' => QueueTicket::STATUS_WAITING,
            'queued_at' => now(),
        ]);

        $this->actingAs($user)
            ->delete(route('member.queue.destroy', $otherTicket))
            ->assertNotFound();

        $this->delete(route('member.queue.destroy', $ownTicket))
            ->assertRedirect(route('status.antrean'));

        $this->assertDatabaseHas('queue_tickets', [
            'id' => $ownTicket->getKey(),
            'status' => QueueTicket::STATUS_CANCELLED,
        ]);
        $this->assertDatabaseHas('queue_tickets', [
            'id' => $otherTicket->getKey(),
            'status' => QueueTicket::STATUS_WAITING,
        ]);
    }
}
