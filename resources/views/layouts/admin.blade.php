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
<body class="relative min-h-screen bg-ivory text-charcoal">
    @if (session('show_alya_opening'))
        <x-alya-opening subtitle="PANEL MANAJEMEN ALYA • PRESISI & ARTISTIK" />
    @endif
    <x-particle-canvas mode="workspace" />
    {{-- Mobile Top Bar --}}
    <header class="sticky top-0 z-30 flex items-center justify-between gap-2 border-b border-sand bg-linen/95 px-4 py-3 backdrop-blur lg:hidden">
        <div class="flex min-w-0 items-center gap-2.5">
            <button type="button"
                    id="admin-sidebar-open"
                    aria-label="Buka menu sidebar"
                    class="inline-flex h-11 w-11 shrink-0 items-center justify-center rounded-xl border border-sand bg-white text-charcoal transition hover:border-bronze hover:text-bronze">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5"/>
                </svg>
            </button>
            <img src="{{ \App\Models\Setting::logoUrl() }}"
                 alt="Logo {{ config('atelier.brand_name') }}"
                 class="h-8 w-8 shrink-0 rounded-full border border-bronze/40 bg-white object-cover">
            <span class="truncate font-serif text-lg font-semibold text-charcoal">{{ config('atelier.brand_name') }}</span>
        </div>

        @auth
            <span class="shrink-0 rounded-full bg-bronze/15 px-2.5 py-1 text-[10px] font-semibold uppercase tracking-[0.12em] text-bronze">
                {{ auth()->user()->isSuperadmin() ? 'SUPERADMIN' : 'ADMIN' }}
            </span>
        @endauth
    </header>

    {{-- Mobile Backdrop --}}
    <div id="admin-sidebar-backdrop" class="fixed inset-0 z-40 hidden bg-charcoal/40 backdrop-blur-xs lg:hidden"></div>

    {{-- Left Vertical Sidebar --}}
    <aside id="admin-sidebar"
           class="fixed inset-y-0 left-0 z-50 flex w-64 -translate-x-full flex-col border-r border-sand bg-linen transition-transform duration-200 ease-out lg:translate-x-0">
        {{-- Brand Header --}}
        <div class="flex items-center justify-between border-b border-sand px-5 py-5">
            @auth
                <button type="button"
                        onclick="window.openLogoModal()"
                        title="Kelola Logo Website"
                        class="group flex items-center gap-3 text-left">
                    <img
                        src="{{ \App\Models\Setting::logoUrl() }}"
                        alt="Logo {{ config('atelier.brand_name') }}"
                        class="h-10 w-10 shrink-0 rounded-full border border-bronze/40 bg-white object-cover transition group-hover:border-bronze"
                    >
                    <div>
                        <span class="block font-serif text-xl font-semibold leading-tight text-charcoal">{{ config('atelier.brand_name') }}</span>
                        <span class="block text-[8px] font-medium uppercase leading-snug tracking-[0.1em] text-taupe">
                            <span class="font-semibold text-bronze">A</span> – Akurat,
                            <span class="font-semibold text-bronze">L</span> – Lengkap,
                            <span class="font-semibold text-bronze">Y</span> – Yakin,
                            <span class="font-semibold text-bronze">A</span> – Artistik
                        </span>
                    </div>
                </button>
            @else
                <a href="{{ route('admin.portfolios.index') }}" class="flex items-center gap-3">
                    <img
                        src="{{ \App\Models\Setting::logoUrl() }}"
                        alt="Logo {{ config('atelier.brand_name') }}"
                        class="h-10 w-10 shrink-0 rounded-full border border-bronze/40 bg-white object-cover"
                    >
                    <div>
                        <span class="block font-serif text-xl font-semibold leading-tight text-charcoal">{{ config('atelier.brand_name') }}</span>
                        <span class="block text-[8px] font-medium uppercase leading-snug tracking-[0.1em] text-taupe">
                            <span class="font-semibold text-bronze">A</span> – Akurat,
                            <span class="font-semibold text-bronze">L</span> – Lengkap,
                            <span class="font-semibold text-bronze">Y</span> – Yakin,
                            <span class="font-semibold text-bronze">A</span> – Artistik
                        </span>
                    </div>
                </a>
            @endauth

            <button type="button"
                    id="admin-sidebar-close"
                    aria-label="Tutup menu sidebar"
                    class="inline-flex h-8 w-8 items-center justify-center rounded-lg text-taupe hover:bg-white hover:text-charcoal lg:hidden">
                &times;
            </button>
        </div>

        {{-- Navigation Menu --}}
        @auth
            <nav class="flex-1 space-y-1.5 overflow-y-auto px-3 py-5 text-sm font-medium">
                @php
                    $isPortfolio = request()->routeIs('admin.portfolios.index', 'admin.portfolios.create', 'admin.portfolios.edit');
                    $isTrash = request()->routeIs('admin.portfolios.trash');
                    $isTestimonial = request()->routeIs('admin.testimonials.*');
                    $isActivity = request()->routeIs('admin.activity-logs.*');
                    $isUsers = request()->routeIs('admin.users.*');
                    $isBoutiqueProfile = request()->routeIs('admin.boutique-profile.*');
                    $isAccount = request()->routeIs('admin.account.*');
                @endphp

                <a href="{{ route('admin.portfolios.index') }}"
                   class="flex items-center gap-3 rounded-xl px-3.5 py-2.5 transition {{ $isPortfolio ? 'bg-bronze text-white shadow-xs' : 'text-charcoal/80 hover:bg-white hover:text-bronze' }}">
                    <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 0 1 3.182 0l5.159 5.159m-1.5-1.5 1.409-1.409a2.25 2.25 0 0 1 3.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 0 0 1.5-1.5V6a1.5 1.5 0 0 0-1.5-1.5H3.75A1.5 1.5 0 0 0 2.25 6v12a1.5 1.5 0 0 0 1.5 1.5Z"/>
                    </svg>
                    <span>Portofolio</span>
                </a>

                <a href="{{ route('admin.portfolios.trash') }}"
                   class="flex items-center gap-3 rounded-xl px-3.5 py-2.5 transition {{ $isTrash ? 'bg-bronze text-white shadow-xs' : 'text-charcoal/80 hover:bg-white hover:text-bronze' }}">
                    <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0"/>
                    </svg>
                    <span>Arsip Terhapus</span>
                </a>

                <a href="{{ route('admin.testimonials.index') }}"
                   class="flex items-center gap-3 rounded-xl px-3.5 py-2.5 transition {{ $isTestimonial ? 'bg-bronze text-white shadow-xs' : 'text-charcoal/80 hover:bg-white hover:text-bronze' }}">
                    <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M7.5 8.25h9m-9 3H12m-9.75 1.51c0 1.6 1.123 2.994 2.707 3.227 1.129.166 2.27.293 3.423.379.35.026.67.21.865.501L12 21l2.755-4.133a1.14 1.14 0 0 1 .865-.501 48.172 48.172 0 0 0 3.423-.379c1.584-.233 2.707-1.626 2.707-3.228V6.741c0-1.602-1.123-2.995-2.707-3.228A48.394 48.394 0 0 0 12 3c-2.392 0-4.744.175-7.043.513C3.373 3.746 2.25 5.14 2.25 6.741v6.018Z"/>
                    </svg>
                    <span>Testimoni</span>
                </a>

                @if (auth()->user()?->isSuperadmin())
                    <a href="{{ route('admin.activity-logs.index') }}"
                       class="flex items-center gap-3 rounded-xl px-3.5 py-2.5 transition {{ $isActivity ? 'bg-bronze text-white shadow-xs' : 'text-charcoal/80 hover:bg-white hover:text-bronze' }}">
                        <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/>
                        </svg>
                        <span>Riwayat Aktivitas</span>
                    </a>

                    <a href="{{ route('admin.users.index') }}"
                       class="flex items-center gap-3 rounded-xl px-3.5 py-2.5 transition {{ $isUsers ? 'bg-bronze text-white shadow-xs' : 'text-charcoal/80 hover:bg-white hover:text-bronze' }}">
                        <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z"/>
                        </svg>
                        <span>Kelola Pegawai</span>
                    </a>
                @endif

                <a href="{{ route('admin.boutique-profile.edit') }}"
                   class="flex items-center gap-3 rounded-xl px-3.5 py-2.5 transition {{ $isBoutiqueProfile ? 'bg-bronze text-white shadow-xs' : 'text-charcoal/80 hover:bg-white hover:text-bronze' }}">
                    <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z"/>
                    </svg>
                    <span>Profil &amp; Lokasi {{ config('atelier.brand_name') }}</span>
                </a>

                <a href="{{ route('admin.account.edit') }}"
                   class="flex items-center gap-3 rounded-xl px-3.5 py-2.5 transition {{ $isAccount ? 'bg-bronze text-white shadow-xs' : 'text-charcoal/80 hover:bg-white hover:text-bronze' }}">
                    <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 5.25a3 3 0 0 1 3 3m3 0a6 6 0 0 1-7.029 5.912c-.563-.097-1.159.026-1.563.43L10.5 17.25H8.25v2.25H6v2.25H2.25v-2.818c0-.597.237-1.17.659-1.591l6.499-6.499c.404-.404.527-1 .43-1.563A6 6 0 1 1 21.75 8.25Z"/>
                    </svg>
                    <span>Pengaturan Akun</span>
                </a>
            </nav>

            {{-- Sidebar Footer: User Info, View Website, Logout --}}
            <div class="border-t border-sand bg-white/70 p-4">
                <div class="mb-3 rounded-xl border border-sand bg-ivory px-3.5 py-2.5">
                    <p class="truncate text-xs font-semibold text-charcoal">{{ auth()->user()->name }}</p>
                    <p class="mt-0.5 text-[10px] font-semibold uppercase tracking-[0.14em] text-bronze">
                        {{ auth()->user()->isSuperadmin() ? 'SUPERADMIN' : 'ADMIN' }}
                    </p>
                </div>

                <div class="space-y-2">
                    <a href="{{ route('home') }}" target="_blank" rel="noopener noreferrer"
                       class="flex w-full items-center justify-center gap-2 rounded-xl border border-sand bg-white px-3.5 py-2 text-xs font-semibold text-charcoal transition hover:border-bronze hover:text-bronze">
                        <span>Lihat Website</span>
                        <span aria-hidden="true">&rarr;</span>
                    </a>

                    <form action="{{ route('admin.logout') }}" method="POST">
                        @csrf
                        <button type="submit"
                                class="flex w-full items-center justify-center rounded-xl border border-red-200 bg-red-50 px-3.5 py-2 text-xs font-semibold text-red-700 transition hover:bg-red-100">
                            Keluar
                        </button>
                    </form>
                </div>
            </div>
        @endauth
    </aside>

    {{-- Main Content --}}
    <div class="relative z-10 lg:pl-64">
        <main class="mx-auto max-w-6xl px-4 py-8 sm:px-6 lg:px-8">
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
    </div>

    @auth
        <x-logo-modal />
    @endauth

    <script>
        (function () {
            const sidebar = document.getElementById('admin-sidebar');
            const backdrop = document.getElementById('admin-sidebar-backdrop');
            const openBtn = document.getElementById('admin-sidebar-open');
            const closeBtn = document.getElementById('admin-sidebar-close');

            const openSidebar = () => {
                sidebar?.classList.remove('-translate-x-full');
                backdrop?.classList.remove('hidden');
            };

            const closeSidebar = () => {
                sidebar?.classList.add('-translate-x-full');
                backdrop?.classList.add('hidden');
            };

            openBtn?.addEventListener('click', openSidebar);
            closeBtn?.addEventListener('click', closeSidebar);
            backdrop?.addEventListener('click', closeSidebar);
        })();
    </script>
</body>
</html>
