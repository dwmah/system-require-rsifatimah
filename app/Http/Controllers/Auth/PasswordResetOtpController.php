<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\PasswordResetOtp;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PasswordResetOtpController extends Controller
{
    public function show(Request $request): View
    {
        return view('auth.verify-password-otp', [
            'email' => $request->query('email'),
        ]);
    }

    public function verify(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email'],
            'otp' => ['required', 'digits:6'],
        ]);

        $otpRecord = PasswordResetOtp::query()
            ->where('email', Str::lower(trim($validated['email'])))
            ->whereNull('consumed_at')
            ->latest()
            ->first();

        if (! $otpRecord || $otpRecord->expires_at->isPast() || $otpRecord->attempts >= 5) {
            return back()->withInput()->withErrors(['otp' => 'Kode OTP tidak valid atau sudah kedaluwarsa.']);
        }

        if (! Hash::check($validated['otp'], $otpRecord->otp_hash)) {
            $otpRecord->increment('attempts');

            return back()->withInput()->withErrors(['otp' => 'Kode OTP tidak valid atau sudah kedaluwarsa.']);
        }

        $user = User::query()
            ->whereKey($otpRecord->user_id)
            ->where('role', User::ROLE_APPLICANT)
            ->where('is_active', true)
            ->first();

        if (! $user) {
            return back()->withErrors(['otp' => 'Kode OTP tidak valid atau sudah kedaluwarsa.']);
        }

        $otpRecord->update(['consumed_at' => now()]);
        $token = Password::broker()->createToken($user);

        $request->session()->put('password_reset_verified_email', $user->email);

        return redirect()->route('password.reset', [
            'token' => $token,
            'email' => $user->email,
        ]);
    }
}
