<x-layouts.auth
    :title="$title"
    :card-title="$title"
    back-url="{{ route('login') }}"
    back-label="Kembali ke login pelamar"
>
    @if ($errors->any())
        <div class="mb-5 p-3.5 bg-red-50 border border-red-200 rounded-xl text-xs text-red-700">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route($role === 'superadmin' ? 'superadmin.login.store' : 'admin.login.store') }}" class="space-y-4">
        @csrf
        <div>
            <label for="email" class="block text-xs font-semibold text-slate-700 mb-1.5">Alamat Email</label>
            <input type="email" name="email" id="email" value="{{ old('email') }}" required autofocus autocomplete="username" class="w-full rounded-lg text-sm py-2 px-3.5 border border-slate-300">
        </div>
        <div>
            <label for="password" class="block text-xs font-semibold text-slate-700 mb-1.5">Password</label>
            <input type="password" name="password" id="password" required autocomplete="current-password" class="w-full rounded-lg text-sm py-2 px-3.5 border border-slate-300">
        </div>
        <x-ui.button type="submit" variant="primary" size="md" class="w-full py-2.5 font-semibold text-sm">
            Masuk
        </x-ui.button>
    </form>
</x-layouts.auth>
