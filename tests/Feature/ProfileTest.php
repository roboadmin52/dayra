<?php

namespace Tests\Feature;

use App\Models\Staff;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_profile_page_is_displayed(): void
    {
        $staff = Staff::factory()->create();

        $response = $this
            ->actingAs($staff)
            ->get('/profile');

        $response->assertOk();
    }

    public function test_profile_information_can_be_updated(): void
    {
        $staff = Staff::factory()->create();

        $response = $this
            ->actingAs($staff)
            ->patch('/profile', [
                'name' => 'Test User',
                'email' => 'test@example.com',
            ]);

        $response
            ->assertSessionHasNoErrors()
            ->assertRedirect('/profile');

        $staff->refresh();

        $this->assertSame('Test User', $staff->name);
        $this->assertSame('test@example.com', $staff->email);
        $this->assertNull($staff->email_verified_at);
    }

    public function test_email_verification_status_is_unchanged_when_the_email_address_is_unchanged(): void
    {
        $staff = Staff::factory()->create();

        $response = $this
            ->actingAs($staff)
            ->patch('/profile', [
                'name' => 'Test User',
                'email' => $staff->email,
            ]);

        $response
            ->assertSessionHasNoErrors()
            ->assertRedirect('/profile');

        $this->assertNotNull($staff->refresh()->email_verified_at);
    }

    public function test_user_can_delete_their_account(): void
    {
        $staff = Staff::factory()->create();

        $response = $this
            ->actingAs($staff)
            ->delete('/profile', [
                'password' => 'password',
            ]);

        $response
            ->assertSessionHasNoErrors()
            ->assertRedirect('/');

        $this->assertGuest();
        $this->assertSoftDeleted($staff);
    }

    public function test_correct_password_must_be_provided_to_delete_account(): void
    {
        $staff = Staff::factory()->create();

        $response = $this
            ->actingAs($staff)
            ->from('/profile')
            ->delete('/profile', [
                'password' => 'wrong-password',
            ]);

        $response
            ->assertSessionHasErrorsIn('userDeletion', 'password')
            ->assertRedirect('/profile');

        $this->assertNotNull($staff->fresh());
    }
}
