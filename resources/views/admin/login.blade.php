<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login Admin — {{ config('atelier.brand_name') }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="relative flex min-h-screen items-center justify-center bg-ivory px-4 py-12 text-charcoal">
    <x-alya-opening subtitle="PORTAL MANAJEMEN ALYA • PRESISI & ARTISTIK" />
    <x-particle-canvas mode="public" />
    <div class="relative z-10 w-full max-w-md">
        <div class="mb-8 text-center">
            <a href="{{ route('home') }}" class="inline-block">
                <img
                    src="{{ \App\Models\Setting::logoUrl() }}"
                    alt="Logo {{ config('atelier.brand_name') }}"
                    class="mx-auto h-14 w-14 rounded-full border border-bronze/40 bg-white object-cover shadow-sm"
                >
            </a>
            <h1 class="mt-4 font-serif text-3xl font-semibold text-charcoal">{{ config('atelier.brand_name') }}</h1>
            <p class="mt-1 text-[10px] font-medium uppercase tracking-[0.14em] text-taupe">
                <span class="font-semibold text-bronze">A</span> – Akurat,
                <span class="font-semibold text-bronze">L</span> – Lengkap,
                <span class="font-semibold text-bronze">Y</span> – Yakin,
                <span class="font-semibold text-bronze">A</span> – Artistik
            </p>
        </div>

        <div class="rounded-3xl border border-sand bg-white p-8 shadow-lg">
            @if (session('success'))
                <div class="mb-5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-xs text-emerald-800">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-xs text-red-800">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('admin.login.submit') }}" method="POST" class="space-y-5">
                @csrf

                <div>
                    <label for="login" class="block text-xs font-semibold uppercase tracking-[0.14em] text-taupe">
                        Username atau Email Admin
                    </label>
                    <input
                        id="login"
                        type="text"
                        name="login"
                        value="{{ old('login', old('email')) }}"
                        required
                        autofocus
                        placeholder="adminalya123"
                        class="mt-2 w-full rounded-xl border border-sand bg-ivory/60 px-4 py-3 text-sm text-charcoal focus:border-bronze focus:bg-white focus:outline-none"
                    >
                </div>

                <div>
                    <label for="password" class="block text-xs font-semibold uppercase tracking-[0.14em] text-taupe">
                        Kata Sandi
                    </label>
                    <div class="relative mt-2">
                        <input
                            id="password"
                            type="password"
                            name="password"
                            required
                            placeholder="••••••••"
                            class="w-full rounded-xl border border-sand bg-ivory/60 px-4 py-3 pr-11 text-sm text-charcoal focus:border-bronze focus:bg-white focus:outline-none"
                        >
                        <button type="button"
                                onclick="window.togglePasswordVisibility('password', this)"
                                aria-label="Tampilkan atau sembunyikan kata sandi"
                                class="absolute right-3 top-1/2 -translate-y-1/2 text-taupe transition hover:text-bronze">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/>
                            </svg>
                        </button>
                    </div>
                </div>

                <div class="flex items-center justify-between">
                    <label class="inline-flex items-center gap-2 text-xs text-taupe">
                        <input type="checkbox" name="remember" value="1" class="rounded border-sand text-bronze focus:ring-bronze">
                        <span>Ingat sesi saya</span>
                    </label>
                </div>

                <button type="submit"
                        class="w-full rounded-full bg-charcoal px-6 py-3.5 text-xs font-semibold uppercase tracking-[0.16em] text-ivory transition hover:bg-bronze">
                    Masuk ke Panel Admin
                </button>
            </form>
        </div>

        <p class="mt-6 text-center text-xs text-taupe">
            <a href="{{ route('home') }}" class="transition hover:text-bronze">&larr; Kembali ke Halaman Utama</a>
        </p>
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
</body>
</html>
