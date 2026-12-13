<?php

namespace Tests\Feature;

use App\Models\EmployeeProfile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_profile_page_is_displayed(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->get('/profile');

        $response
            ->assertOk()
            ->assertSee('New Password')
            ->assertSee('Confirm New Password')
            ->assertDontSee('Generate a strong password');
    }

    public function test_profile_success_notice_is_set_to_auto_dismiss(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->withSession(['photo_updated' => 'Profile photo updated successfully.'])
            ->get('/profile')
            ->assertOk()
            ->assertSee('Profile photo updated successfully.')
            ->assertSee('data-auto-dismiss="5000"', false);
    }

    public function test_user_can_upload_a_profile_photo_larger_than_two_megabytes(): void
    {
        Storage::fake('public');

        $user = User::factory()->create([
            'profile_type' => EmployeeProfile::class,
        ]);
        $profile = EmployeeProfile::create([
            'user_id' => $user->id,
            'branch_id' => $user->branch_id,
            'employee_number' => 'EMP-PROFILE-PHOTO-LARGE',
            'first_name' => 'Profile',
            'last_name' => 'Photo',
            'position' => 'Staff',
            'date_hired' => now()->subYear()->toDateString(),
        ]);
        $user->update(['profile_id' => $profile->id]);

        $this->actingAs($user)
            ->from('/profile')
            ->post(route('profile.photo.save'), [
                'profile_photo' => UploadedFile::fake()->image('profile.png')->size(4 * 1024),
            ])
            ->assertRedirect('/profile')
            ->assertSessionHasNoErrors();

        $this->assertNotNull($profile->fresh()->profile_photo);
        Storage::disk('public')->assertExists($profile->fresh()->profile_photo);
    }

    public function test_profile_information_can_be_updated(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->patch('/profile', [
                'name' => 'Test User',
                'email' => 'test@example.com',
            ]);

        $response
            ->assertSessionHasNoErrors()
            ->assertRedirect('/profile');

        $user->refresh();

        $this->assertSame('Test User', $user->name);
        $this->assertSame('test@example.com', $user->email);
        $this->assertNull($user->email_verified_at);
    }

    public function test_email_verification_status_is_unchanged_when_the_email_address_is_unchanged(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->patch('/profile', [
                'name' => 'Test User',
                'email' => $user->email,
            ]);

        $response
            ->assertSessionHasNoErrors()
            ->assertRedirect('/profile');

        $this->assertNotNull($user->refresh()->email_verified_at);
    }

    public function test_user_can_delete_their_account(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->delete('/profile', [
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
            ->from('/profile')
            ->delete('/profile', [
                'password' => 'wrong-password',
            ]);

        $response
            ->assertSessionHasErrorsIn('userDeletion', 'password')
            ->assertRedirect('/profile');

        $this->assertNotNull($user->fresh());
    }
}
