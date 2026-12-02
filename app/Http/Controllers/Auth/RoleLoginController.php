<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class RoleLoginController extends Controller
{
    public function create(string $role): View
    {
        abort_unless(in_array($role, [User::ROLE_ADMIN, User::ROLE_SUPERADMIN], true), 404);

        return view('auth.role-login', [
            'role' => $role,
            'title' => $role === User::ROLE_SUPERADMIN ? 'Masuk Superadmin' : 'Masuk Admin',
        ]);
    }

    public function store(Request $request, string $role): RedirectResponse
    {
        abort_unless(in_array($role, [User::ROLE_ADMIN, User::ROLE_SUPERADMIN], true), 404);

        $validated = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
            'remember' => ['nullable', 'boolean'],
        ]);

        $user = User::query()
            ->where('email', $validated['email'])
            ->where('role', $role)
            ->where('is_active', true)
            ->first();

        if (! $user || ! Hash::check($validated['password'], $user->password)) {
            throw ValidationException::withMessages([
                'email' => 'Email atau password tidak valid untuk halaman login ini.',
            ]);
        }

        Auth::login($user, $request->boolean('remember'));
        $request->session()->regenerate();

        $intended = $request->session()->get('url.intended');
        if ($intended && str_contains($intended, '/portal')) {
            $request->session()->forget('url.intended');
        }

        return redirect()->intended(route('admin.dashboard'));
    }
}
