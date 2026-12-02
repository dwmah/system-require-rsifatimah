<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\View\View;

class NewPasswordController extends Controller
{
    /**
     * Display the password reset view.
     */
    public function create(Request $request, string $token): View
    {
        abort_unless($request->session()->get('password_reset_verified_email') === $request->query('email'), 403);

        return view('auth.reset-password', [
            'token' => $token,
            'email' => $request->query('email'),
        ]);
    }

    /**
     * Handle an incoming new password request.
     */
    public function store(Request $request): RedirectResponse
    {
        abort_unless($request->session()->get('password_reset_verified_email') === $request->input('email'), 403);

        $user = User::where('email', $request->input('email'))->first();
        $passwordRules = ['required', 'confirmed', 'min:8'];
        if ($user?->isApplicant()) {
            $passwordRules[] = 'regex:/^(?=.*[A-Za-z])(?=.*\d).+$/';
        }

        $request->validate([
            'token' => ['required'],
            'email' => ['required', 'email'],
            'password' => $passwordRules,
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'password.required' => 'Password baru wajib diisi.',
            'password.min' => 'Password minimal terdiri dari 8 karakter.',
            'password.regex' => 'Password harus mengandung kombinasi huruf dan angka.',
            'password.confirmed' => 'Konfirmasi password tidak sesuai.',
        ]);

        $user = User::where('email', $request->email)
            ->where('role', User::ROLE_APPLICANT)
            ->first();

        // If user doesn't exist or is not active, fail securely without revealing details
        if (! $user || ! $user->is_active) {
            return back()->withInput($request->only('email'))
                ->withErrors(['email' => 'Permintaan reset password tidak dapat diproses. Akun tidak ditemukan atau tidak aktif.']);
        }

        $status = Password::broker()->reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function (User $user, string $password) {
                $user->forceFill([
                    'password' => $password,
                    'remember_token' => Str::random(60),
                ])->save();

                event(new PasswordReset($user));
            }
        );

        if ($status === Password::PASSWORD_RESET) {
            $request->session()->forget('password_reset_verified_email');

            return redirect()->route('login')->with('status', 'Password berhasil diperbarui. Silakan masuk kembali.');
        }

        return back()->withInput($request->only('email'))
            ->withErrors(['email' => trans($status)]);
    }
}
