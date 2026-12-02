<?php

namespace Tests\Feature;

use App\Models\Faculty;
use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login_when_accessing_dashboard(): void
    {
        $response = $this->get('/dashboard');

        $response->assertRedirect('/login');
    }

    public function test_authenticated_user_is_redirected_to_dashboard_from_login(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/login');

        $response->assertRedirect('/dashboard');
    }

    public function test_user_can_register_with_phone_and_profile_is_created(): void
    {
        $faculty = Faculty::factory()->create();

        $response = $this->post('/register', [
            'name' => 'Andi Pratama',
            'email' => 'andi@karyakampus.test',
            'phone' => '081234567899',
            'faculty_id' => $faculty->id,
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
        ]);

        $response->assertRedirect('/dashboard');
        $this->assertAuthenticated();

        $user = User::where('email', 'andi@karyakampus.test')->firstOrFail();
        $this->assertSame('081234567899', $user->phone);
        $this->assertDatabaseHas('profiles', ['user_id' => $user->id]);
    }

    public function test_registration_requires_phone_field(): void
    {
        $response = $this->post('/register', [
            'name' => 'Tanpa Telepon',
            'email' => 'nophone@karyakampus.test',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
        ]);

        $response->assertSessionHasErrors('phone');
        $this->assertGuest();
    }

    public function test_user_can_login_and_logout(): void
    {
        $user = User::factory()->create();

        $loginResponse = $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $loginResponse->assertRedirect('/dashboard');
        $this->assertAuthenticatedAs($user);

        $logoutResponse = $this->post('/logout');

        $logoutResponse->assertRedirect('/');
        $this->assertGuest();
    }

    public function test_user_can_confirm_password(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get('/confirm-password')->assertOk();

        $response = $this->actingAs($user)->post('/confirm-password', [
            'password' => 'password',
        ]);

        $response->assertRedirect('/dashboard');
        $response->assertSessionHasNoErrors();
    }

    public function test_user_can_request_password_reset_link(): void
    {
        Notification::fake();

        $user = User::factory()->create();

        $response = $this->post('/forgot-password', [
            'email' => $user->email,
        ]);

        $response->assertSessionHas('status');
        Notification::assertSentTo($user, ResetPassword::class);
    }

    public function test_user_can_verify_email(): void
    {
        $user = User::factory()->unverified()->create();

        $verificationUrl = URL::temporarySignedRoute(
            'verification.verify',
            now()->addMinutes(60),
            ['id' => $user->id, 'hash' => sha1($user->email)]
        );

        $response = $this->actingAs($user)->get($verificationUrl);

        $response->assertRedirect('/dashboard?verified=1');
        $this->assertTrue($user->fresh()->hasVerifiedEmail());
    }

    public function test_authenticated_user_can_view_and_update_profile_singleton(): void
    {
        Storage::fake('public');

        $faculty = Faculty::factory()->create();
        $user = User::factory()->create(['faculty_id' => $faculty->id]);
        $user->profile()->create();

        $this->actingAs($user)->get('/profile')->assertOk();
        $this->actingAs($user)->get('/profile/edit')->assertOk();

        $response = $this->actingAs($user)->put('/profile', [
            'name' => 'Nama Baru',
            'phone' => '089876543210',
            'faculty_id' => $faculty->id,
            'prodi' => 'Teknik Informatika',
            'angkatan' => 2024,
            'bio' => 'Mahasiswa aktif peneliti sistem terdistribusi.',
            'linkedin_url' => 'https://linkedin.com/in/nama-baru',
            'avatar' => UploadedFile::fake()->image('avatar.png'),
        ]);

        $response->assertRedirect('/profile');
        $user->refresh();

        $this->assertSame('Nama Baru', $user->name);
        $this->assertSame('089876543210', $user->phone);
        $this->assertSame('avatars/'.$user->id.'.png', $user->avatar_path);
        Storage::disk('public')->assertExists('avatars/'.$user->id.'.png');
        $this->assertDatabaseHas('profiles', [
            'user_id' => $user->id,
            'prodi' => 'Teknik Informatika',
            'angkatan' => 2024,
        ]);
    }
}
