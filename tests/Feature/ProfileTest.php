<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_profile_page_is_displayed(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->get(route('member.profile'));

        $response->assertOk()
            ->assertViewIs('member.profile-saya')
            ->assertSee(route('member.ai'));
    }

    public function test_profile_information_can_be_updated(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->patch(route('member.profile.update'), [
                'name' => 'Test User',
                'email' => 'test@example.com',
                'phone' => '081234567890',
                'date_of_birth' => '1990-08-15',
                'training_focus' => 'Strength training',
                'favorite_zone' => 'Free Weights',
            ]);

        $response
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('member.profile'));

        $user->refresh();

        $this->assertSame('Test User', $user->name);
        $this->assertSame('test@example.com', $user->email);
        $this->assertSame('081234567890', $user->phone);
        $this->assertSame('1990-08-15', $user->date_of_birth->format('Y-m-d'));
        $this->assertSame('Strength training', $user->training_focus);
        $this->assertSame('Free Weights', $user->favorite_zone);
        $this->assertNull($user->email_verified_at);
    }

    public function test_profile_rejects_a_future_date_of_birth(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->patch(route('member.profile.update'), [
                'name' => $user->name,
                'email' => $user->email,
                'date_of_birth' => today()->addDay()->toDateString(),
            ])
            ->assertSessionHasErrors('date_of_birth');

        $this->assertNull($user->fresh()->date_of_birth);
    }

    public function test_email_verification_status_is_unchanged_when_the_email_address_is_unchanged(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->patch(route('member.profile.update'), [
                'name' => 'Test User',
                'email' => $user->email,
            ]);

        $response
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('member.profile'));

        $this->assertNotNull($user->refresh()->email_verified_at);
    }

    public function test_user_can_delete_their_account(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->delete(route('profile.destroy'), [
                'password' => 'password',
            ]);

        $response
            ->assertSessionHasNoErrors()
            ->assertRedirect('/');

        $this->assertGuest();
        $this->assertNull($user->fresh());
    }

    public function test_correct_password_must_be_provided_to_delete_account(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->from(route('member.profile'))
            ->delete(route('profile.destroy'), [
                'password' => 'wrong-password',
            ]);

        $response
            ->assertSessionHasErrorsIn('userDeletion', 'password')
            ->assertRedirect(route('member.profile'));

        $this->assertNotNull($user->fresh());
    }
}
