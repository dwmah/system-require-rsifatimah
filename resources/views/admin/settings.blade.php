<x-layouts.admin title="Pengaturan Akun">
    <x-slot name="sidebar"><x-navigation.admin-sidebar /></x-slot>

    <div class="mx-auto max-w-3xl space-y-6">
        <header>
            <p class="text-sm font-semibold text-rsi-700">Akun pengguna</p>
            <h1 class="mt-1 text-2xl font-bold tracking-tight text-slate-900">Pengaturan Akun</h1>
            <p class="mt-2 max-w-xl text-sm leading-6 text-slate-600">Perbarui nama, email login, dan password akun panel Anda.</p>
        </header>

        <form method="POST" action="{{ route('admin.settings.update') }}" class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            @csrf
            @method('PATCH')

            <section class="border-b border-slate-200 px-5 py-6 sm:px-7" aria-labelledby="identity-heading">
                <h2 id="identity-heading" class="font-semibold text-slate-900">Identitas akun</h2>
                <p class="mt-1 text-sm text-slate-500">Email ini digunakan sebagai username saat login admin.</p>

                <div class="mt-5 grid gap-5 sm:grid-cols-2">
                    <div>
                        <label class="mb-1.5 block text-sm font-semibold text-slate-800" for="name">Nama lengkap</label>
                        <input id="name" name="name" type="text" value="{{ old('name', $user->name) }}" required autocomplete="name" class="w-full rounded-lg border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 shadow-sm transition focus:border-rsi-600 focus:ring-rsi-600">
                        @error('name')<p class="mt-1.5 text-sm text-rose-700">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="mb-1.5 block text-sm font-semibold text-slate-800" for="email">Email login</label>
                        <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" required autocomplete="email" class="w-full rounded-lg border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 shadow-sm transition focus:border-rsi-600 focus:ring-rsi-600">
                        @error('email')<p class="mt-1.5 text-sm text-rose-700">{{ $message }}</p>@enderror
                    </div>
                </div>
            </section>

            <section class="border-b border-slate-200 bg-slate-50 px-5 py-6 sm:px-7" aria-labelledby="password-heading">
                <h2 id="password-heading" class="font-semibold text-slate-900">Ganti password</h2>
                <p class="mt-1 text-sm leading-6 text-slate-500">Kosongkan kedua field jika password tidak ingin diubah.</p>

                <div class="mt-5 grid gap-5 sm:grid-cols-2">
                    <div>
                        <label class="mb-1.5 block text-sm font-semibold text-slate-800" for="password">Password baru</label>
                        <input id="password" name="password" type="password" autocomplete="new-password" class="w-full rounded-lg border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 shadow-sm transition focus:border-rsi-600 focus:ring-rsi-600">
                        <p class="mt-1.5 text-xs leading-5 text-slate-500">Minimal 8 karakter.</p>
                        @error('password')<p class="mt-1.5 text-sm text-rose-700">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="mb-1.5 block text-sm font-semibold text-slate-800" for="password_confirmation">Konfirmasi password baru</label>
                        <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" class="w-full rounded-lg border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 shadow-sm transition focus:border-rsi-600 focus:ring-rsi-600">
                    </div>
                </div>
            </section>

            <div class="flex flex-col-reverse gap-3 px-5 py-4 sm:flex-row sm:justify-end sm:px-7">
                <x-ui.button href="{{ route('admin.dashboard') }}" variant="ghost" size="md">Batal</x-ui.button>
                <x-ui.button type="submit" variant="primary" size="md">Simpan perubahan</x-ui.button>
            </div>
        </form>
    </div>
</x-layouts.admin>
