<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin Panel — ' . config('atelier.brand_name'))</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-ivory text-charcoal">
    <header class="border-b border-sand bg-white/90 backdrop-blur">
        <div class="mx-auto flex max-w-7xl items-center justify-between px-4 py-4 sm:px-6 lg:px-8">
            <div class="flex items-center gap-4 sm:gap-6">
                <a href="{{ route('admin.portfolios.index') }}" class="flex items-center gap-3">
                    <span class="flex h-9 w-9 items-center justify-center rounded-full bg-charcoal font-serif text-base font-semibold text-ivory">
                        AS
                    </span>
                    <div>
                        <span class="block font-serif text-xl font-semibold text-charcoal">{{ config('atelier.brand_name') }}</span>
                        <span class="block text-[10px] font-semibold uppercase tracking-[0.2em] text-bronze">Panel Admin</span>
                    </div>
                </a>

                @auth
                    <nav class="hidden items-center gap-4 border-l border-sand pl-5 text-xs font-semibold uppercase tracking-[0.12em] sm:flex">
                        <a href="{{ route('admin.portfolios.index') }}"
                           class="{{ request()->routeIs('admin.portfolios.*') ? 'text-bronze' : 'text-taupe hover:text-charcoal' }} transition">
                            Portofolio
                        </a>
                        <a href="{{ route('admin.activity-logs.index') }}"
                           class="{{ request()->routeIs('admin.activity-logs.*') ? 'text-bronze' : 'text-taupe hover:text-charcoal' }} transition">
                            Riwayat Aktivitas
                        </a>
                    </nav>
                @endauth
            </div>

            <div class="flex items-center gap-3 sm:gap-5">
                <a href="{{ route('home') }}" target="_blank" rel="noopener noreferrer"
                   class="hidden text-xs font-semibold uppercase tracking-[0.12em] text-taupe transition hover:text-bronze sm:inline-block">
                    Lihat Website &rarr;
                </a>

                @auth
                    <span class="hidden text-xs text-taupe md:inline-block">
                        Masuk sebagai <strong class="font-semibold text-charcoal">{{ auth()->user()->name }}</strong>
                    </span>

                    <form action="{{ route('admin.logout') }}" method="POST">
                        @csrf
                        <button type="submit"
                                class="rounded-full border border-sand bg-ivory px-4 py-2 text-xs font-semibold text-charcoal transition hover:border-red-300 hover:bg-red-50 hover:text-red-700">
                            Keluar
                        </button>
                    </form>
                @endauth
            </div>
        </div>
    </header>

    <main class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
        @if (session('success'))
            <div class="mb-6 flex items-center justify-between rounded-2xl border border-emerald-200 bg-emerald-50 px-5 py-3.5 text-sm text-emerald-900">
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if (session('error'))
            <div class="mb-6 flex items-center justify-between rounded-2xl border border-red-200 bg-red-50 px-5 py-3.5 text-sm text-red-900">
                <span>{{ session('error') }}</span>
            </div>
        @endif

        @yield('content')
    </main>
</body>
</html>
