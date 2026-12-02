<x-layouts.auth
    title="Verifikasi OTP"
    card-title="Verifikasi Kode OTP"
    card-subtitle="Masukkan kode 6 digit yang dikirim ke email Anda. Kode berlaku selama 5 menit."
    back-url="{{ route('password.request') }}"
    back-label="Kembali ke Lupa Password"
>
    @if ($errors->any())
        <div class="mb-5 rounded-xl border border-red-200 bg-red-50 p-3.5 text-xs text-red-700">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('password.otp.verify') }}" class="space-y-4">
        @csrf
        <div>
            <label for="email" class="mb-1.5 block text-xs font-semibold text-slate-700">Alamat Email</label>
            <input id="email" name="email" type="email" value="{{ old('email', $email) }}" required readonly class="w-full rounded-lg border border-slate-200 bg-slate-50 px-3.5 py-2 text-sm text-slate-700">
        </div>
        <div>
            <label for="otp" class="mb-1.5 block text-xs font-semibold text-slate-700">Kode OTP</label>
            <input id="otp" name="otp" type="text" inputmode="numeric" pattern="[0-9]{6}" maxlength="6" required autofocus autocomplete="one-time-code" class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-center text-lg tracking-[0.35em] text-slate-900 focus:border-rsi-600 focus:outline-hidden focus:ring-2 focus:ring-rsi-100">
        </div>
        <x-ui.button type="submit" variant="primary" size="md" class="w-full">Verifikasi OTP</x-ui.button>
    </form>

    <p class="mt-5 text-center text-xs text-slate-500">Belum menerima kode? <a href="{{ route('password.request') }}" class="font-semibold text-rsi-700 hover:underline">Kirim ulang</a></p>
</x-layouts.auth>
