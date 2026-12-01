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
<body class="flex min-h-screen items-center justify-center bg-gradient-to-br from-linen via-ivory to-linen px-4 py-12 text-charcoal">
    <div class="w-full max-w-md">
        <div class="mb-8 text-center">
            <a href="{{ route('home') }}" class="inline-flex h-12 w-12 items-center justify-center rounded-full border border-bronze/40 bg-white font-serif text-xl font-semibold text-bronze shadow-sm">
                AS
            </a>
            <h1 class="mt-4 font-serif text-3xl font-semibold text-charcoal">{{ config('atelier.brand_name') }}</h1>
            <p class="mt-1 text-xs font-semibold uppercase tracking-[0.2em] text-taupe">Login Pengelola Portofolio</p>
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
                    <label for="email" class="block text-xs font-semibold uppercase tracking-[0.14em] text-taupe">
                        Email Admin
                    </label>
                    <input
                        id="email"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                        autofocus
                        placeholder="admin@atelier.test"
                        class="mt-2 w-full rounded-xl border border-sand bg-ivory/60 px-4 py-3 text-sm text-charcoal focus:border-bronze focus:bg-white focus:outline-none"
                    >
                </div>

                <div>
                    <label for="password" class="block text-xs font-semibold uppercase tracking-[0.14em] text-taupe">
                        Kata Sandi
                    </label>
                    <input
                        id="password"
                        type="password"
                        name="password"
                        required
                        placeholder="••••••••"
                        class="mt-2 w-full rounded-xl border border-sand bg-ivory/60 px-4 py-3 text-sm text-charcoal focus:border-bronze focus:bg-white focus:outline-none"
                    >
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
</body>
</html>
