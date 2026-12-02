<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\PasswordResetOtp;
use App\Models\User;
use App\Notifications\ApplicantPasswordResetOtpNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PasswordResetLinkController extends Controller
{
    public function create(): View
    {
        return view('auth.forgot-password');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'email' => ['required_without:identifier', 'nullable', 'email'],
            'identifier' => ['required_without:email', 'nullable', 'email'],
        ], [
            'email.required_without' => 'Alamat email terdaftar wajib diisi.',
            'email.email' => 'Format alamat email tidak valid.',
            'identifier.required_without' => 'Alamat email terdaftar wajib diisi.',
            'identifier.email' => 'Format alamat email tidak valid.',
        ]);

        $email = Str::lower(trim((string) ($request->input('email') ?? $request->input('identifier'))));
        $user = User::query()
            ->whereRaw('lower(email) = ?', [$email])
            ->where('role', User::ROLE_APPLICANT)
            ->where('is_active', true)
            ->first();

        if ($user) {
            PasswordResetOtp::query()
                ->where('email', $user->email)
                ->whereNull('consumed_at')
                ->update(['consumed_at' => now()]);

            $otp = (string) random_int(100000, 999999);
            PasswordResetOtp::create([
                'user_id' => $user->id,
                'email' => $user->email,
                'otp_hash' => Hash::make($otp),
                'expires_at' => now()->addMinutes(5),
            ]);

            $user->notify(new ApplicantPasswordResetOtpNotification($otp));
        }

        return redirect()->route('password.otp.show', ['email' => $email])->with(
            'status',
            'Jika data tersebut terdaftar dan akun masih aktif, kode OTP akan dikirim ke email Anda.'
        );
    }
}
