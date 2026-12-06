@extends('layouts.admin')

@section('title', 'Pengaturan Akun — ' . config('atelier.brand_name'))

@section('content')
    <div class="mb-6">
        <a href="{{ route('admin.portfolios.index') }}" class="text-xs font-semibold uppercase tracking-[0.14em] text-taupe transition hover:text-bronze">
            &larr; Kembali ke Portofolio
        </a>
        <h1 class="mt-2 font-serif text-3xl font-semibold text-charcoal sm:text-4xl">Pengaturan Akun</h1>
        <p class="mt-1 text-sm text-taupe">Ganti kata sandi akun Anda secara berkala untuk menjaga keamanan panel admin.</p>
    </div>

    <div class="max-w-xl rounded-3xl border border-sand bg-white p-6 shadow-sm sm:p-8">
        <div class="mb-6 rounded-2xl border border-sand bg-linen/60 p-4 text-xs">
            <p class="font-semibold text-charcoal">{{ auth()->user()->name }}</p>
            <p class="mt-0.5 text-taupe">
                Username: <strong>{{ auth()->user()->username ?? '-' }}</strong>
                &middot; Peran: <strong>{{ auth()->user()->isSuperadmin() ? 'Pemilik (Superadmin)' : 'Pegawai (Admin)' }}</strong>
            </p>
        </div>

        @if ($errors->any())
            <div class="mb-5 rounded-xl border border-red-200 bg-red-50 p-3 text-xs text-red-800">
                <ul class="list-disc space-y-1 pl-4">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.account.password.update') }}" method="POST" class="space-y-5">
            @csrf
            @method('PUT')

            <div>
                <label for="current_password" class="block text-xs font-semibold uppercase tracking-[0.14em] text-taupe">
                    Kata Sandi Saat Ini
                </label>
                <div class="relative mt-1.5">
                    <input
                        id="current_password"
                        type="password"
                        name="current_password"
                        required
                        class="w-full rounded-xl border border-sand bg-ivory/60 px-4 py-2.5 pr-11 text-sm focus:border-bronze focus:bg-white focus:outline-none"
                    >
                    <button type="button"
                            onclick="window.togglePasswordVisibility('current_password', this)"
                            aria-label="Tampilkan atau sembunyikan kata sandi"
                            class="absolute right-3 top-1/2 -translate-y-1/2 text-taupe transition hover:text-bronze">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/>
                        </svg>
                    </button>
                </div>
            </div>

            <div>
                <label for="new_password" class="block text-xs font-semibold uppercase tracking-[0.14em] text-taupe">
                    Kata Sandi Baru
                </label>
                <div class="relative mt-1.5">
                    <input
                        id="new_password"
                        type="password"
                        name="password"
                        required
                        placeholder="Minimal 6 karakter"
                        class="w-full rounded-xl border border-sand bg-ivory/60 px-4 py-2.5 pr-11 text-sm focus:border-bronze focus:bg-white focus:outline-none"
                    >
                    <button type="button"
                            onclick="window.togglePasswordVisibility('new_password', this)"
                            aria-label="Tampilkan atau sembunyikan kata sandi"
                            class="absolute right-3 top-1/2 -translate-y-1/2 text-taupe transition hover:text-bronze">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/>
                        </svg>
                    </button>
                </div>
            </div>

            <div>
                <label for="password_confirmation" class="block text-xs font-semibold uppercase tracking-[0.14em] text-taupe">
                    Konfirmasi Kata Sandi Baru
                </label>
                <div class="relative mt-1.5">
                    <input
                        id="password_confirmation"
                        type="password"
                        name="password_confirmation"
                        required
                        class="w-full rounded-xl border border-sand bg-ivory/60 px-4 py-2.5 pr-11 text-sm focus:border-bronze focus:bg-white focus:outline-none"
                    >
                    <button type="button"
                            onclick="window.togglePasswordVisibility('password_confirmation', this)"
                            aria-label="Tampilkan atau sembunyikan kata sandi"
                            class="absolute right-3 top-1/2 -translate-y-1/2 text-taupe transition hover:text-bronze">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/>
                        </svg>
                    </button>
                </div>
            </div>

            <button type="submit"
                    class="rounded-full bg-bronze px-7 py-3 text-xs font-semibold uppercase tracking-[0.14em] text-white shadow-sm transition hover:bg-bronze-dark">
                Simpan Kata Sandi Baru
            </button>
        </form>
    </div>

    <script>
        window.togglePasswordVisibility = function (inputId, btn) {
            const input = document.getElementById(inputId);
            if (!input) {
                return;
            }
            const isPassword = input.type === 'password';
            input.type = isPassword ? 'text' : 'password';
            btn.classList.toggle('text-bronze', isPassword);
        };
    </script>
@endsection
