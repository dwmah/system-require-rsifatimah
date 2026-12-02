<?php

namespace Tests\Feature;

use App\Models\User;
use App\Notifications\ApplicantPasswordResetOtpNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\RateLimiter;
use Tests\TestCase;

class ApplicantPasswordResetOtpTest extends TestCase
{
    use RefreshDatabase;

    public function test_active_applicant_receives_otp_notification(): void
    {
        Notification::fake();
        $applicant = User::factory()->create(['email' => 'applicant@example.com']);

        $response = $this->post(route('password.email'), ['email' => $applicant->email]);

        $response->assertSessionHas('status');
        Notification::assertSentTo($applicant, ApplicantPasswordResetOtpNotification::class);
        $this->assertDatabaseHas('password_reset_otps', ['email' => $applicant->email]);
    }

    public function test_admin_does_not_receive_applicant_otp(): void
    {
        Notification::fake();
        $admin = User::factory()->admin()->create(['email' => 'admin@example.com']);

        $this->post(route('password.email'), ['email' => $admin->email]);

        Notification::assertNothingSent();
        $this->assertDatabaseMissing('password_reset_otps', ['email' => $admin->email]);
    }

    public function test_valid_otp_creates_password_broker_token(): void
    {
        Notification::fake();
        $applicant = User::factory()->create(['email' => 'applicant@example.com']);

        $this->post(route('password.email'), ['email' => $applicant->email]);
        $notification = Notification::sent($applicant, ApplicantPasswordResetOtpNotification::class)->first();

        $response = $this->post(route('password.otp.verify'), [
            'email' => $applicant->email,
            'otp' => $notification->otp,
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('password_reset_tokens', ['email' => $applicant->email]);
    }

    public function test_invalid_otp_is_rejected(): void
    {
        Notification::fake();
        $applicant = User::factory()->create(['email' => 'applicant@example.com']);

        $this->post(route('password.email'), ['email' => $applicant->email]);

        $response = $this->post(route('password.otp.verify'), [
            'email' => $applicant->email,
            'otp' => '000000',
        ]);

        $response->assertSessionHasErrors('otp');
        $this->assertDatabaseHas('password_reset_otps', ['email' => $applicant->email, 'attempts' => 1]);
    }

    public function test_new_otp_invalidates_previous_otp(): void
    {
        Notification::fake();
        $applicant = User::factory()->create(['email' => 'applicant@example.com']);
        RateLimiter::clear('password-reset-target:'.hash('sha256', $applicant->email));

        $this->post(route('password.email'), ['email' => $applicant->email]);
        $this->post(route('password.email'), ['email' => $applicant->email]);

        $this->assertDatabaseCount('password_reset_otps', 2);
        $this->assertDatabaseHas('password_reset_otps', ['email' => $applicant->email, 'consumed_at' => null]);
    }
}
