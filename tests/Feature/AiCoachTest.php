<?php

namespace Tests\Feature;

use App\Models\Equipment;
use App\Models\GymZone;
use App\Models\QueueTicket;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request as ClientRequest;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class AiCoachTest extends TestCase
{
    use RefreshDatabase;

    public function test_member_can_view_the_ai_coach_with_their_profile_and_live_equipment(): void
    {
        config(['services.gemini.key' => 'test-gemini-key']);

        $user = User::factory()->create([
            'training_focus' => 'Hipertrofi',
            'favorite_zone' => 'Free Weights',
            'membership_type' => 'GOLD PLUS',
        ]);
        $zone = GymZone::query()->create([
            'name' => 'Free Weights',
            'slug' => 'free-weights',
            'max_capacity' => 12,
            'is_active' => true,
        ]);
        Equipment::query()->create([
            'gym_zone_id' => $zone->getKey(),
            'name' => 'Bench Press',
            'code' => 'BP-01',
            'queue_limit' => 5,
            'estimated_duration_minutes' => 10,
            'is_active' => true,
        ]);

        $response = $this->actingAs($user)->get(route('member.ai'));

        $response->assertOk()
            ->assertViewIs('member.ai-coach')
            ->assertSee('Gymbro AI Online')
            ->assertSee('Hipertrofi')
            ->assertSee('Bench Press')
            ->assertSee(route('member.ai.ask'));
    }

    public function test_member_question_uses_live_profile_equipment_and_conversation_history(): void
    {
        config(['services.gemini.key' => 'test-gemini-key']);
        Http::preventStrayRequests();
        Http::fake([
            'https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash:generateContent' => Http::response([
                'candidates' => [[
                    'content' => [
                        'parts' => [['text' => 'Atur posisi tubuh dengan stabil.']],
                    ],
                ]],
            ]),
        ]);

        $user = User::factory()->create([
            'name' => 'Dina Member',
            'training_focus' => 'Hipertrofi',
            'favorite_zone' => 'Free Weights',
            'membership_type' => 'GOLD PLUS',
        ]);
        $zone = GymZone::query()->create([
            'name' => 'Free Weights',
            'slug' => 'free-weights',
            'max_capacity' => 12,
            'is_active' => true,
        ]);
        $benchPress = Equipment::query()->create([
            'gym_zone_id' => $zone->getKey(),
            'name' => 'Bench Press',
            'code' => 'BP-01',
            'queue_limit' => 5,
            'estimated_duration_minutes' => 10,
            'is_active' => true,
        ]);
        Equipment::query()->create([
            'gym_zone_id' => $zone->getKey(),
            'name' => 'Alat Tidak Aktif',
            'code' => 'OFF-01',
            'queue_limit' => 5,
            'estimated_duration_minutes' => 10,
            'is_active' => false,
        ]);
        QueueTicket::query()->create([
            'user_id' => $user->getKey(),
            'equipment_id' => $benchPress->getKey(),
            'queue_date' => today(),
            'ticket_number' => 1,
            'status' => QueueTicket::STATUS_WAITING,
            'queued_at' => now(),
        ]);

        $response = $this->actingAs($user)->postJson(route('member.ai.ask'), [
            'message' => 'Bagaimana memakai bench press?',
            'history' => [
                ['role' => 'user', 'text' => 'Saya ingin latihan dada.'],
                ['role' => 'model', 'text' => 'Kita bisa mulai dengan bench press.'],
            ],
        ]);

        $response->assertOk()
            ->assertExactJson(['message' => 'Atur posisi tubuh dengan stabil.']);

        Http::assertSent(function (ClientRequest $request): bool {
            $payload = $request->data();
            $instruction = $payload['system_instruction']['parts'][0]['text'];

            return $request->url() === 'https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash:generateContent'
                && str_contains($instruction, '"nama_member":"Dina Member"')
                && str_contains($instruction, '"fokus_latihan":"Hipertrofi"')
                && str_contains($instruction, '"zona_favorit":"Free Weights"')
                && str_contains($instruction, '"membership_type":"GOLD PLUS"')
                && str_contains($instruction, '"antrean_aktif_hari_ini":1')
                && str_contains($instruction, 'Bench Press')
                && ! str_contains($instruction, 'Alat Tidak Aktif')
                && $payload['contents'][0]['role'] === 'user'
                && $payload['contents'][1]['role'] === 'model'
                && $payload['contents'][2]['parts'][0]['text'] === 'Bagaimana memakai bench press?';
        });
    }

    public function test_member_gets_a_friendly_response_when_the_gemini_key_is_missing(): void
    {
        config(['services.gemini.key' => null]);
        Http::preventStrayRequests();

        $response = $this->actingAs(User::factory()->create())
            ->postJson(route('member.ai.ask'), ['message' => 'Buat program latihan']);

        $response->assertServiceUnavailable()
            ->assertJsonPath('message', 'Gymbro AI belum siap digunakan. Silakan hubungi admin untuk mengatur layanan AI.');

        Http::assertNothingSent();
    }

    public function test_member_gets_a_friendly_response_when_gemini_cannot_be_reached(): void
    {
        config(['services.gemini.key' => 'test-gemini-key']);
        Http::preventStrayRequests();
        Http::fake([
            'https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash:generateContent' => Http::failedConnection(),
        ]);

        $response = $this->actingAs(User::factory()->create())
            ->postJson(route('member.ai.ask'), ['message' => 'Buat program latihan']);

        $response->assertServiceUnavailable()
            ->assertJsonPath('message', 'Gymbro AI sedang sulit terhubung. Coba lagi beberapa saat, ya.');
    }

    public function test_member_gets_a_friendly_response_when_gemini_returns_an_error(): void
    {
        config(['services.gemini.key' => 'test-gemini-key']);
        Http::preventStrayRequests();
        Http::fake([
            'https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash:generateContent' => Http::response([
                'error' => ['message' => 'Upstream error details'],
            ], 429),
        ]);

        $response = $this->actingAs(User::factory()->create())
            ->postJson(route('member.ai.ask'), ['message' => 'Buat program latihan']);

        $response->assertStatus(502)
            ->assertJsonPath('message', 'Maaf, Gymbro AI belum bisa menjawab saat ini. Silakan coba lagi nanti.');
    }

    public function test_member_question_is_validated_before_calling_gemini(): void
    {
        config(['services.gemini.key' => 'test-gemini-key']);
        Http::preventStrayRequests();

        $response = $this->actingAs(User::factory()->create())
            ->postJson(route('member.ai.ask'), ['message' => str_repeat('a', 2001)]);

        $response->assertUnprocessable()
            ->assertJsonPath('errors.message.0', 'Pesan maksimal 2.000 karakter.');

        Http::assertNothingSent();
    }

    public function test_guest_is_redirected_to_login_from_the_ai_coach(): void
    {
        $this->get(route('member.ai'))
            ->assertRedirect(route('login'));
    }
}
