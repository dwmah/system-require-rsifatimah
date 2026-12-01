<x-layouts.admin title="Manajemen Admin">
    <x-slot name="sidebar"><x-navigation.admin-sidebar /></x-slot>

    <div class="space-y-7">
        <header class="flex flex-col gap-5 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:flex-row sm:items-center sm:justify-between sm:p-6">
            <div class="flex items-start gap-4">
                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-rsi-50 text-rsi-700">
                    <svg class="h-6 w-6" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 21v-2a4 4 0 00-4-4H6a4 4 0 00-4 4v2m7-10a4 4 0 100-8 4 4 0 000 8zm8 10v-2a4 4 0 00-3-3.87m-1-12a4 4 0 010 7.75" />
                    </svg>
                </div>
                <div>
                    <p class="text-sm font-semibold text-rsi-700">Administrasi akses</p>
                    <h1 class="mt-1 text-2xl font-bold tracking-tight text-slate-900">Manajemen Admin</h1>
                    <p class="mt-1 max-w-2xl text-sm leading-6 text-slate-600">Kelola akun yang dapat mengakses panel administrasi rekrutmen.</p>
                </div>
            </div>
            <x-ui.button href="{{ route('admin.admins.create') }}" variant="primary" size="md" class="shrink-0">
                <svg class="h-4 w-4" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                Tambah Admin
            </x-ui.button>
        </header>

        <section aria-labelledby="active-admins-heading" class="space-y-3">
            <div class="flex flex-col gap-1 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <h2 id="active-admins-heading" class="text-lg font-bold text-slate-900">Akun admin</h2>
                    <p class="text-sm text-slate-500">Akun yang masih tersedia untuk digunakan.</p>
                </div>
                <span class="text-sm font-medium text-slate-500">{{ $admins->count() }} akun</span>
            </div>

            <div class="space-y-3">
                @forelse ($admins as $admin)
                    <article class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm transition-shadow hover:shadow-md sm:p-5">
                        <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                            <div class="flex min-w-0 items-center gap-3">
                                <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-rsi-50 text-sm font-bold text-rsi-700">
                                    {{ strtoupper(substr($admin->name, 0, 2)) }}
                                </div>
                                <div class="min-w-0">
                                    <h3 class="truncate font-semibold text-slate-900">{{ $admin->name }}</h3>
                                    <p class="truncate text-sm text-slate-600">{{ $admin->email }}</p>
                                    <div class="mt-1.5 flex flex-wrap items-center gap-2 text-xs">
                                        <span class="inline-flex items-center gap-1.5 font-medium {{ $admin->is_active ? 'text-emerald-700' : 'text-amber-700' }}">
                                            <span class="h-2 w-2 rounded-full {{ $admin->is_active ? 'bg-emerald-500' : 'bg-amber-500' }}" aria-hidden="true"></span>
                                            {{ $admin->is_active ? 'Aktif' : 'Nonaktif' }}
                                        </span>
                                        <span class="text-slate-400" aria-hidden="true">•</span>
                                        <span class="text-slate-500">Admin rekrutmen</span>
                                    </div>
                                </div>
                            </div>
                            <div class="flex flex-wrap gap-2 lg:justify-end">
                                <x-ui.button href="{{ route('admin.admins.edit', $admin) }}" variant="outline" size="md">
                                    Edit akun
                                </x-ui.button>
                                <form method="POST" action="{{ route('admin.admins.destroy', $admin) }}">
                                    @csrf
                                    @method('DELETE')
                                    <x-ui.button type="submit" variant="danger" size="md">
                                        Arsipkan
                                    </x-ui.button>
                                </form>
                            </div>
                        </div>
                    </article>
                @empty
                    <div class="rounded-xl border border-dashed border-slate-300 bg-white px-6 py-10 text-center">
                        <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-slate-100 text-slate-500">
                            <svg class="h-6 w-6" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 21v-2a4 4 0 00-4-4H6a4 4 0 00-4 4v2m7-10a4 4 0 100-8 4 4 0 000 8zm8 10v-2a4 4 0 00-3-3.87m-1-12a4 4 0 010 7.75" />
                            </svg>
                        </div>
                        <h3 class="mt-4 font-semibold text-slate-900">Belum ada akun admin aktif</h3>
                        <p class="mx-auto mt-1 max-w-md text-sm leading-6 text-slate-600">Buat akun admin agar tim dapat mengelola proses rekrutmen.</p>
                        <x-ui.button href="{{ route('admin.admins.create') }}" variant="outline" size="md" class="mt-5">
                            Buat akun admin
                        </x-ui.button>
                    </div>
                @endforelse
            </div>
        </section>

        <section aria-labelledby="deleted-admins-heading" class="space-y-3">
            <div class="flex flex-col gap-1 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <h2 id="deleted-admins-heading" class="text-lg font-bold text-slate-900">Arsip akun</h2>
                    <p class="text-sm text-slate-500">Pulihkan akun atau hapus permanen jika sudah tidak diperlukan.</p>
                </div>
                <span class="text-sm font-medium text-slate-500">{{ $deletedAdmins->count() }} akun</span>
            </div>

            <div class="space-y-3">
                @forelse ($deletedAdmins as $admin)
                    <article class="rounded-xl border border-amber-200 bg-amber-50/50 p-4 sm:p-5">
                        <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                            <div class="flex min-w-0 items-center gap-3">
                                <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-white text-sm font-bold text-slate-500 ring-1 ring-amber-200">
                                    {{ strtoupper(substr($admin->name, 0, 2)) }}
                                </div>
                                <div class="min-w-0">
                                    <h3 class="truncate font-semibold text-slate-900">{{ $admin->name }}</h3>
                                    <p class="truncate text-sm text-slate-600">{{ $admin->email }}</p>
                                    <span class="mt-1.5 inline-flex items-center rounded-md bg-amber-100 px-2 py-1 text-xs font-semibold text-amber-800">Diarsipkan</span>
                                </div>
                            </div>
                            <div class="flex flex-wrap gap-2 lg:justify-end">
                                <form method="POST" action="{{ route('admin.admins.restore', $admin->id) }}">
                                    @csrf
                                    <x-ui.button type="submit" variant="secondary" size="md">
                                        Pulihkan
                                    </x-ui.button>
                                </form>
                                <form method="POST" action="{{ route('admin.admins.force-delete', $admin->id) }}">
                                    @csrf
                                    @method('DELETE')
                                    <input type="hidden" name="email_confirmation" value="{{ $admin->email }}">
                                    <x-ui.button type="submit" variant="danger" size="md">
                                        Hapus permanen
                                    </x-ui.button>
                                </form>
                            </div>
                        </div>
                    </article>
                @empty
                    <div class="rounded-xl border border-dashed border-slate-300 bg-slate-50 px-6 py-8 text-center">
                        <p class="text-sm font-medium text-slate-700">Belum ada akun di arsip.</p>
                        <p class="mt-1 text-sm text-slate-500">Akun yang diarsipkan akan muncul di sini.</p>
                    </div>
                @endforelse
            </div>
        </section>
    </div>
</x-layouts.admin>
