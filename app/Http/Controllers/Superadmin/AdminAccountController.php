<?php

namespace App\Http\Controllers\Superadmin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\AdminAccountDeletionService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AdminAccountController extends Controller
{
    public function __construct(private readonly AdminAccountDeletionService $deletionService) {}

    public function index(): View
    {
        return view('superadmin.admins.index', [
            'admins' => User::query()->where('role', User::ROLE_ADMIN)->latest()->get(),
            'deletedAdmins' => User::onlyTrashed()->where('role', User::ROLE_ADMIN)->latest('deleted_at')->get(),
        ]);
    }

    public function create(): View
    {
        return view('superadmin.admins.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => User::ROLE_ADMIN,
            'is_active' => true,
            'email_verified_at' => now(),
        ]);

        return redirect()->route('admin.admins.index')->with('success', 'Akun admin berhasil dibuat.');
    }

    public function edit(User $admin): View
    {
        abort_unless($admin->isAdmin() && ! $admin->isSuperadmin(), 404);

        return view('superadmin.admins.edit', compact('admin'));
    }

    public function update(Request $request, User $admin): RedirectResponse
    {
        abort_unless($admin->isAdmin() && ! $admin->isSuperadmin(), 404);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email,'.$admin->id],
            'is_active' => ['required', 'boolean'],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ]);

        if (! empty($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        $admin->update($validated);

        return redirect()->route('admin.admins.index')->with('success', 'Akun admin berhasil diperbarui.');
    }

    public function destroy(User $admin): RedirectResponse
    {
        abort_unless($admin->isAdmin() && ! $admin->isSuperadmin(), 404);
        $admin->delete();

        return redirect()->route('admin.admins.index')->with('success', 'Akun admin dipindahkan ke arsip.');
    }

    public function restore(int $admin): RedirectResponse
    {
        $deletedAdmin = User::onlyTrashed()->findOrFail($admin);
        abort_unless($deletedAdmin->isAdmin() && ! $deletedAdmin->isSuperadmin(), 404);
        $deletedAdmin->restore();

        return redirect()->route('admin.admins.index')->with('success', 'Akun admin berhasil dipulihkan.');
    }

    public function forceDelete(Request $request, int $admin): RedirectResponse
    {
        $deletedAdmin = User::onlyTrashed()->findOrFail($admin);
        $request->validate(['email_confirmation' => ['required', 'email']]);
        $this->deletionService->forceDelete($deletedAdmin, $request->user(), $request->string('email_confirmation')->toString());

        return redirect()->route('admin.admins.index')->with('success', 'Akun admin dihapus permanen.');
    }
}
