<x-layouts.admin title="Edit Admin">
    <x-slot name="sidebar"><x-navigation.admin-sidebar /></x-slot>

    <div class="mx-auto max-w-3xl space-y-6">
        <header class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
            <div>
                <p class="text-sm font-semibold text-rsi-700">Manajemen Admin</p>
                <h1 class="mt-1 text-2xl font-bold tracking-tight text-slate-900">Edit akun admin</h1>
                <p class="mt-2 max-w-xl text-sm leading-6 text-slate-600">Perbarui identitas, status akses, atau password akun ini.</p>
            </div>
            <x-ui.button href="{{ route('admin.admins.index') }}" variant="secondary" size="md">
                Kembali
            </x-ui.button>
        </header>

        <form method="POST" action="{{ route('admin.admins.update', $admin) }}" class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            @csrf
            @method('PATCH')
            <div class="border-b border-slate-200 px-5 py-5 sm:px-7">
                <div class="flex items-center gap-3">
                    <div class="flex h-11 w-11 items-center justify-center rounded-full bg-rsi-50 text-sm font-bold text-rsi-700">
                        {{ strtoupper(substr($admin->name, 0, 2)) }}
                    </div>
                    <div>
                        <h2 class="font-semibold text-slate-900">{{ $admin->name }}</h2>
                        <p class="text-sm text-slate-500">{{ $admin->email }}</p>
                    </div>
                </div>
            </div>
            <div class="grid gap-5 px-5 py-6 sm:grid-cols-2 sm:px-7">
                <div class="sm:col-span-2">
                    <label class="mb-1.5 block text-sm font-semibold text-slate-800" for="name">Nama lengkap</label>
                    <input id="name" name="name" type="text" value="{{ old('name', $admin->name) }}" required autocomplete="name" class="w-full rounded-lg border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 shadow-sm transition focus:border-rsi-600 focus:ring-rsi-600">
                    @error('name')<p class="mt-1.5 text-sm text-rose-700">{{ $message }}</p>@enderror
                </div>
                <div class="sm:col-span-2">
                    <label class="mb-1.5 block text-sm font-semibold text-slate-800" for="email">Alamat email</label>
                    <input id="email" name="email" type="email" value="{{ old('email', $admin->email) }}" required autocomplete="email" class="w-full rounded-lg border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 shadow-sm transition focus:border-rsi-600 focus:ring-rsi-600">
                    @error('email')<p class="mt-1.5 text-sm text-rose-700">{{ $message }}</p>@enderror
                </div>
                <div class="sm:col-span-2">
                    <label class="mb-1.5 block text-sm font-semibold text-slate-800" for="is_active">Status akses</label>
                    <select id="is_active" name="is_active" required class="w-full rounded-lg border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 shadow-sm transition focus:border-rsi-600 focus:ring-rsi-600">
                        <option value="1" @selected(old('is_active', $admin->is_active))>Aktif, dapat masuk ke panel</option>
                        <option value="0" @selected(! old('is_active', $admin->is_active))>Nonaktif, akses ditolak</option>
                    </select>
                    @error('is_active')<p class="mt-1.5 text-sm text-rose-700">{{ $message }}</p>@enderror
                </div>
            </div>
            <div class="border-y border-slate-200 bg-slate-50 px-5 py-5 sm:px-7">
                <h2 class="font-semibold text-slate-900">Ganti password</h2>
                <p class="mt-1 text-sm leading-6 text-slate-500">Kosongkan kedua field jika password tidak ingin diubah.</p>
                <div class="mt-4 grid gap-5 sm:grid-cols-2">
                    <div>
                        <label class="mb-1.5 block text-sm font-semibold text-slate-800" for="password">Password baru</label>
                        <input id="password" name="password" type="password" autocomplete="new-password" class="w-full rounded-lg border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 shadow-sm transition focus:border-rsi-600 focus:ring-rsi-600">
                        @error('password')<p class="mt-1.5 text-sm text-rose-700">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="mb-1.5 block text-sm font-semibold text-slate-800" for="password_confirmation">Konfirmasi password baru</label>
                        <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" class="w-full rounded-lg border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 shadow-sm transition focus:border-rsi-600 focus:ring-rsi-600">
                    </div>
                </div>
            </div>
            <div class="flex flex-col-reverse gap-3 bg-white px-5 py-4 sm:flex-row sm:justify-end sm:px-7">
                <x-ui.button href="{{ route('admin.admins.index') }}" variant="ghost" size="md">Batal</x-ui.button>
                <x-ui.button type="submit" variant="primary" size="md">Simpan perubahan</x-ui.button>
            </div>
        </form>
    </div>
</x-layouts.admin>
