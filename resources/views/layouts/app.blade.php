<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', config('atelier.brand_name') . ' — ' . config('atelier.tagline'))</title>
    <meta name="description" content="@yield('meta_description', 'Portofolio dan katalog jasa jahit custom bespoke untuk kebaya, jas formal, gaun pesta, batik eksklusif, dan busana kerja.')">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;0,700;1,500&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="relative min-h-screen flex flex-col bg-ivory text-charcoal selection:bg-bronze/20 selection:text-charcoal">
    @if (request()->routeIs('home'))
        <x-alya-opening />
    @endif
    <div id="alya-top-progress"
         class="pointer-events-none fixed left-0 top-0 z-[900] h-[2px] w-0 bg-bronze transition-all duration-300 ease-out"
         aria-hidden="true"></div>
    <x-particle-canvas mode="public" />
    @php
        $waGeneralUrl = \App\Models\Portfolio::whatsappLink('Halo ' . config('atelier.brand_name') . ', saya ingin berkonsultasi mengenai jasa jahit custom.');
    @endphp

    <header class="sticky top-0 z-40 border-b border-sand/80 bg-ivory/90 backdrop-blur-md">
        <div class="mx-auto flex max-w-7xl items-center justify-between gap-3 px-4 py-3.5 sm:px-6 sm:py-4 lg:px-8">
            @auth
                <button type="button"
                        onclick="window.openLogoModal()"
                        title="Kelola Logo Website"
                        class="group flex min-w-0 flex-1 items-center gap-2.5 text-left sm:flex-initial sm:gap-3">
                    <img
                        src="{{ \App\Models\Setting::logoUrl() }}"
                        alt="Logo {{ config('atelier.brand_name') }}"
                        class="h-9 w-9 shrink-0 rounded-full border border-bronze/40 bg-linen object-cover transition group-hover:border-bronze sm:h-10 sm:w-10"
                    >
                    <div class="min-w-0">
                        <span class="block font-serif text-xl font-semibold tracking-wide text-charcoal">
                            {{ config('atelier.brand_name') }}
                        </span>
                        <span class="block text-[8px] font-medium uppercase leading-tight tracking-[0.12em] text-taupe sm:whitespace-nowrap sm:text-[10.5px] sm:tracking-[0.14em]">
                            <span class="font-semibold text-bronze">A</span> – Akurat,
                            <span class="font-semibold text-bronze">L</span> – Lengkap,
                            <span class="font-semibold text-bronze">Y</span> – Yakin,
                            <span class="font-semibold text-bronze">A</span> – Artistik
                        </span>
                    </div>
                </button>
            @else
                <a href="{{ route('home') }}" class="group flex min-w-0 flex-1 items-center gap-2.5 sm:flex-initial sm:gap-3">
                    <img
                        src="{{ \App\Models\Setting::logoUrl() }}"
                        alt="Logo {{ config('atelier.brand_name') }}"
                        class="h-9 w-9 shrink-0 rounded-full border border-bronze/40 bg-linen object-cover transition group-hover:border-bronze sm:h-10 sm:w-10"
                    >
                    <div class="min-w-0">
                        <span class="block font-serif text-xl font-semibold tracking-wide text-charcoal">
                            {{ config('atelier.brand_name') }}
                        </span>
                        <span class="block text-[8px] font-medium uppercase leading-tight tracking-[0.12em] text-taupe sm:whitespace-nowrap sm:text-[10.5px] sm:tracking-[0.14em]">
                            <span class="font-semibold text-bronze">A</span> – Akurat,
                            <span class="font-semibold text-bronze">L</span> – Lengkap,
                            <span class="font-semibold text-bronze">Y</span> – Yakin,
                            <span class="font-semibold text-bronze">A</span> – Artistik
                        </span>
                    </div>
                </a>
            @endauth

            <nav class="hidden items-center gap-8 text-sm font-medium md:flex">
                <a href="{{ route('home') }}"
                   class="{{ request()->routeIs('home') ? 'text-bronze font-semibold' : 'text-charcoal/80 hover:text-bronze' }} transition">
                    Beranda
                </a>
                <a href="{{ route('gallery.index') }}"
                   class="{{ request()->routeIs('gallery.*') ? 'text-bronze font-semibold' : 'text-charcoal/80 hover:text-bronze' }} transition">
                    Galeri Karya
                </a>
                <a href="{{ route('home') }}#proses-jahit" class="text-charcoal/80 transition hover:text-bronze">
                    Proses Jahit
                </a>
                <a href="{{ route('home') }}#simulasi-biaya" class="text-charcoal/80 transition hover:text-bronze">
                    Simulasi Biaya
                </a>
                <a href="{{ route('about') }}"
                   class="{{ request()->routeIs('about') ? 'text-bronze font-semibold' : 'text-charcoal/80 hover:text-bronze' }} transition">
                    Tentang {{ config('atelier.brand_name') }}
                </a>
            </nav>

            <div class="hidden items-center gap-3 md:flex">
                <a href="{{ $waGeneralUrl }}" target="_blank" rel="noopener noreferrer"
                   class="inline-flex items-center gap-2 rounded-full bg-charcoal px-5 py-2.5 text-xs font-semibold uppercase tracking-[0.14em] text-ivory transition hover:bg-bronze">
                    <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M20.52 3.48A11.86 11.86 0 0 0 12.06 0C5.5 0 .16 5.34.16 11.9c0 2.1.55 4.15 1.59 5.95L0 24l6.33-1.66a11.87 11.87 0 0 0 5.73 1.46h.01c6.56 0 11.9-5.34 11.9-11.9 0-3.18-1.24-6.17-3.45-8.42Zm-8.46 18.3a9.87 9.87 0 0 1-5.03-1.38l-.36-.21-3.76.98 1-3.66-.24-.38a9.86 9.86 0 0 1-1.51-5.23c0-5.45 4.44-9.89 9.9-9.89 2.64 0 5.12 1.03 6.99 2.9a9.83 9.83 0 0 1 2.9 6.99c0 5.46-4.44 9.9-9.89 9.9Zm5.42-7.4c-.3-.15-1.76-.87-2.03-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.94 1.17-.17.2-.35.22-.65.07-.3-.15-1.26-.46-2.4-1.48-.89-.79-1.49-1.76-1.66-2.06-.17-.3-.02-.46.13-.61.13-.13.3-.35.45-.52.15-.17.2-.3.3-.5.1-.2.05-.37-.02-.52-.08-.15-.67-1.61-.92-2.21-.24-.58-.49-.5-.67-.51h-.57c-.2 0-.52.07-.79.37-.27.3-1.04 1.02-1.04 2.48s1.07 2.88 1.22 3.08c.15.2 2.1 3.21 5.08 4.5.71.31 1.26.49 1.69.63.71.23 1.36.2 1.87.12.57-.09 1.76-.72 2.01-1.41.25-.7.25-1.29.17-1.41-.07-.12-.27-.2-.57-.35Z"/>
                    </svg>
                    Konsultasi
                </a>
            </div>

            <button type="button" id="mobile-menu-btn" aria-label="Buka menu navigasi"
                    class="inline-flex h-11 w-11 shrink-0 items-center justify-center rounded-xl border border-sand bg-white/80 text-charcoal md:hidden">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
            </button>
        </div>

        <div id="mobile-menu" class="hidden border-t border-sand bg-ivory px-4 py-4 md:hidden">
            <div class="flex flex-col divide-y divide-sand/50 text-sm font-medium">
                <a href="{{ route('home') }}" class="py-3 {{ request()->routeIs('home') ? 'text-bronze font-semibold' : 'text-charcoal' }}">Beranda</a>
                <a href="{{ route('gallery.index') }}" class="py-3 {{ request()->routeIs('gallery.*') ? 'text-bronze font-semibold' : 'text-charcoal' }}">Galeri Karya</a>
                <a href="{{ route('home') }}#proses-jahit" class="py-3 text-charcoal">Proses Jahit</a>
                <a href="{{ route('home') }}#simulasi-biaya" class="py-3 text-charcoal">Simulasi Biaya</a>
                <a href="{{ route('about') }}" class="py-3 {{ request()->routeIs('about') ? 'text-bronze font-semibold' : 'text-charcoal' }}">Tentang {{ config('atelier.brand_name') }}</a>
                <a href="{{ $waGeneralUrl }}" target="_blank" rel="noopener noreferrer"
                   class="mt-3 inline-flex min-h-[44px] items-center justify-center rounded-full bg-charcoal px-5 py-3 text-xs font-semibold uppercase tracking-[0.14em] text-ivory">
                    Konsultasi via WhatsApp
                </a>
            </div>
        </div>
    </header>

    <main class="alya-page-enter relative z-10 flex-1">
        @yield('content')
    </main>

    <footer class="relative z-10 mt-20 border-t border-sand bg-linen/70">
        <div class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
            <div class="grid gap-10 md:grid-cols-3">
                <div>
                    <p class="font-serif text-2xl font-semibold text-charcoal">{{ config('atelier.brand_name') }}</p>
                    <p class="mt-1 text-[10px] font-medium uppercase tracking-[0.14em] text-taupe">
                        <span class="font-semibold text-bronze">A</span> – Akurat,
                        <span class="font-semibold text-bronze">L</span> – Lengkap,
                        <span class="font-semibold text-bronze">Y</span> – Yakin,
                        <span class="font-semibold text-bronze">A</span> – Artistik
                    </p>
                    <p class="mt-4 max-w-sm text-sm leading-relaxed text-taupe">
                        Rumah jahit custom yang memadukan presisi pola anatomis, kurasi kain premium, dan pengerjaan tangan penuh ketelitian untuk momen istimewa Anda.
                    </p>
                </div>

                <div>
                    @php
                        $footerBoutique = \App\Models\Setting::boutiqueProfile();
                    @endphp
                    <h3 class="text-xs font-semibold uppercase tracking-[0.18em] text-charcoal">Kunjungi {{ config('atelier.brand_name') }}</h3>
                    <dl class="mt-4 space-y-2.5 text-sm text-taupe">
                        <div>
                            <dt class="sr-only">Alamat</dt>
                            <dd>{{ $footerBoutique['boutique_address'] }}</dd>
                        </div>
                        <div>
                            <dt class="sr-only">Jam Operasional</dt>
                            <dd>{{ $footerBoutique['boutique_hours'] }}</dd>
                        </div>
                        <div>
                            <dt class="sr-only">WhatsApp</dt>
                            <dd>WhatsApp: {{ config('atelier.whatsapp_display') }}</dd>
                        </div>
                        <div>
                            <dt class="sr-only">Instagram</dt>
                            <dd>
                                <a href="{{ $footerBoutique['instagram_url'] }}" target="_blank" rel="noopener noreferrer" class="transition hover:text-bronze">
                                    Instagram: {{ $footerBoutique['instagram_handle'] }}
                                </a>
                            </dd>
                        </div>
                    </dl>
                </div>

                <div>
                    <h3 class="text-xs font-semibold uppercase tracking-[0.18em] text-charcoal">Navigasi</h3>
                    <ul class="mt-4 space-y-2.5 text-sm text-taupe">
                        <li><a href="{{ route('home') }}" class="transition hover:text-bronze">Beranda</a></li>
                        <li><a href="{{ route('gallery.index') }}" class="transition hover:text-bronze">Galeri Karya</a></li>
                        <li><a href="{{ route('about') }}" class="transition hover:text-bronze">Tentang {{ config('atelier.brand_name') }}</a></li>
                        <li><a href="{{ $waGeneralUrl }}" target="_blank" rel="noopener noreferrer" class="transition hover:text-bronze">Konsultasi WhatsApp</a></li>
                    </ul>
                </div>
            </div>

            <div class="mt-12 flex flex-col items-center justify-between gap-4 border-t border-sand/80 pt-6 text-xs text-taupe sm:flex-row">
                <p>&copy; {{ date('Y') }} {{ config('atelier.brand_name') }}. Seluruh hak cipta dilindungi.</p>
                <p>Dibuat khusus untuk layanan jahit custom &amp; bespoke tailoring.</p>
            </div>
        </div>
    </footer>

    @auth
        <x-logo-modal />
    @endauth

    <script>
        (function () {
            const btn = document.getElementById('mobile-menu-btn');
            const menu = document.getElementById('mobile-menu');
            btn?.addEventListener('click', function () {
                menu?.classList.toggle('hidden');
            });
            menu?.querySelectorAll('a').forEach((link) => {
                link.addEventListener('click', () => menu.classList.add('hidden'));
            });

            const progressBar = document.getElementById('alya-top-progress');
            document.querySelectorAll('a[href]').forEach((anchor) => {
                anchor.addEventListener('click', (event) => {
                    const href = anchor.getAttribute('href') || '';
                    if (
                        !progressBar ||
                        anchor.target === '_blank' ||
                        href.startsWith('#') ||
                        href.startsWith('mailto:') ||
                        href.startsWith('tel:') ||
                        event.metaKey ||
                        event.ctrlKey
                    ) {
                        return;
                    }
                    progressBar.style.width = '78%';
                });
            });
        })();
    </script>
</body>
</html>
