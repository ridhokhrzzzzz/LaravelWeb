@extends('layouts.app')

@section('title', $portfolio->title . ' — ' . config('atelier.brand_name'))

@section('content')
    <div class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8 lg:py-14">
        {{-- Breadcrumb --}}
        <nav aria-label="Breadcrumb" class="mb-8 flex flex-wrap items-center gap-2 text-xs text-taupe">
            <a href="{{ route('home') }}" class="transition hover:text-bronze">Beranda</a>
            <span>/</span>
            <a href="{{ route('gallery.index') }}" class="transition hover:text-bronze">Galeri Karya</a>
            @if ($portfolio->category)
                <span>/</span>
                <a href="{{ route('gallery.index', ['kategori' => $portfolio->category->slug]) }}" class="transition hover:text-bronze">
                    {{ $portfolio->category->name }}
                </a>
            @endif
            <span>/</span>
            <span class="font-medium text-charcoal">{{ $portfolio->title }}</span>
        </nav>

        <div class="grid gap-10 lg:grid-cols-12 lg:items-start">
            {{-- Image Column --}}
            <div class="lg:col-span-6">
                <div class="overflow-hidden rounded-3xl border border-sand bg-white p-3 shadow-md">
                    <div class="aspect-[4/5] overflow-hidden rounded-2xl bg-linen">
                        <img
                            src="{{ $portfolio->imageUrl() }}"
                            alt="{{ $portfolio->title }}"
                            class="h-full w-full object-cover"
                        >
                    </div>
                </div>
            </div>

            {{-- Detail Column --}}
            <div class="lg:col-span-6 lg:pl-4">
                <div class="flex flex-wrap items-center gap-2.5">
                    @if ($portfolio->category)
                        <a href="{{ route('gallery.index', ['kategori' => $portfolio->category->slug]) }}"
                           class="inline-flex items-center rounded-full border border-bronze/40 bg-linen px-3.5 py-1 text-[11px] font-semibold uppercase tracking-[0.16em] text-bronze transition hover:bg-bronze hover:text-ivory">
                            {{ $portfolio->category->name }}
                        </a>
                    @endif

                    @if ($portfolio->is_featured)
                        <span class="inline-flex items-center gap-1.5 rounded-full bg-charcoal px-3.5 py-1 text-[11px] font-semibold uppercase tracking-[0.16em] text-ivory">
                            <span class="h-1.5 w-1.5 rounded-full bg-bronze"></span>
                            Karya Unggulan
                        </span>
                    @endif
                </div>

                <h1 class="mt-5 font-serif text-4xl font-semibold leading-tight text-charcoal sm:text-5xl">
                    {{ $portfolio->title }}
                </h1>

                <div class="mt-6 rounded-2xl border border-sand bg-white/90 p-5">
                    <p class="text-[11px] font-semibold uppercase tracking-[0.18em] text-taupe">
                        Material &amp; Jenis Kain
                    </p>
                    <p class="mt-1.5 font-serif text-2xl font-medium text-charcoal">
                        {{ $portfolio->fabric_type }}
                    </p>
                </div>

                <div class="mt-6">
                    <h2 class="text-xs font-semibold uppercase tracking-[0.18em] text-taupe">
                        Detail Pengerjaan &amp; Karakter Busana
                    </h2>
                    <div class="mt-3 space-y-4 text-sm leading-relaxed text-charcoal/85 sm:text-base">
                        {!! nl2br(e($portfolio->description)) !!}
                    </div>
                </div>

                {{-- Bespoke Assurances --}}
                <div class="mt-8 grid grid-cols-1 gap-3 border-y border-sand py-6 sm:grid-cols-3">
                    <div>
                        <p class="text-[11px] font-semibold uppercase tracking-[0.14em] text-bronze">Ukuran</p>
                        <p class="mt-1 text-xs font-medium text-charcoal">Custom 18+ Titik Ukur</p>
                    </div>
                    <div>
                        <p class="text-[11px] font-semibold uppercase tracking-[0.14em] text-bronze">Fitting</p>
                        <p class="mt-1 text-xs font-medium text-charcoal">Termasuk 2&times; Sesi Fitting</p>
                    </div>
                    <div>
                        <p class="text-[11px] font-semibold uppercase tracking-[0.14em] text-bronze">Kain</p>
                        <p class="mt-1 text-xs font-medium text-charcoal">Bebas Konsultasi Bahan</p>
                    </div>
                </div>

                {{-- Primary WhatsApp CTA --}}
                <div class="mt-8 flex flex-col gap-3 sm:flex-row sm:items-center">
                    <a href="{{ $whatsappUrl }}" target="_blank" rel="noopener noreferrer"
                       class="inline-flex flex-1 items-center justify-center gap-3 rounded-full bg-[#1F7A4C] px-7 py-4 text-xs font-semibold uppercase tracking-[0.15em] text-white shadow-md transition hover:bg-[#17603B]">
                        <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M20.52 3.48A11.86 11.86 0 0 0 12.06 0C5.5 0 .16 5.34.16 11.9c0 2.1.55 4.15 1.59 5.95L0 24l6.33-1.66a11.87 11.87 0 0 0 5.73 1.46h.01c6.56 0 11.9-5.34 11.9-11.9 0-3.18-1.24-6.17-3.45-8.42Zm-8.46 18.3a9.87 9.87 0 0 1-5.03-1.38l-.36-.21-3.76.98 1-3.66-.24-.38a9.86 9.86 0 0 1-1.51-5.23c0-5.45 4.44-9.89 9.9-9.89 2.64 0 5.12 1.03 6.99 2.9a9.83 9.83 0 0 1 2.9 6.99c0 5.46-4.44 9.9-9.89 9.9Zm5.42-7.4c-.3-.15-1.76-.87-2.03-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.94 1.17-.17.2-.35.22-.65.07-.3-.15-1.26-.46-2.4-1.48-.89-.79-1.49-1.76-1.66-2.06-.17-.3-.02-.46.13-.61.13-.13.3-.35.45-.52.15-.17.2-.3.3-.5.1-.2.05-.37-.02-.52-.08-.15-.67-1.61-.92-2.21-.24-.58-.49-.5-.67-.51h-.57c-.2 0-.52.07-.79.37-.27.3-1.04 1.02-1.04 2.48s1.07 2.88 1.22 3.08c.15.2 2.1 3.21 5.08 4.5.71.31 1.26.49 1.69.63.71.23 1.36.2 1.87.12.57-.09 1.76-.72 2.01-1.41.25-.7.25-1.29.17-1.41-.07-.12-.27-.2-.57-.35Z"/>
                        </svg>
                        Pesan / Konsultasi via WhatsApp
                    </a>

                    <a href="{{ route('gallery.index') }}"
                       class="inline-flex items-center justify-center rounded-full border border-sand bg-white px-6 py-4 text-xs font-semibold uppercase tracking-[0.14em] text-charcoal transition hover:border-bronze hover:text-bronze">
                        Kembali ke Galeri
                    </a>
                </div>

                <p class="mt-3 text-xs text-taupe">
                    Pesan WhatsApp akan terisi otomatis dengan nama model &amp; jenis kain ini agar konsultasi lebih cepat.
                </p>
            </div>
        </div>

        {{-- Related Works --}}
        @if ($relatedPortfolios->isNotEmpty())
            <section class="mt-20 border-t border-sand pt-14">
                <div class="flex items-end justify-between gap-4">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-[0.2em] text-bronze">Referensi Serupa</p>
                        <h2 class="mt-1 font-serif text-3xl font-semibold text-charcoal">
                            Karya Lain di Kategori Ini
                        </h2>
                    </div>
                    @if ($portfolio->category)
                        <a href="{{ route('gallery.index', ['kategori' => $portfolio->category->slug]) }}"
                           class="text-xs font-semibold uppercase tracking-[0.14em] text-bronze hover:underline">
                            Lihat Semua
                        </a>
                    @endif
                </div>

                <div class="mt-8 grid gap-7 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($relatedPortfolios as $related)
                        <x-portfolio-card :portfolio="$related" />
                    @endforeach
                </div>
            </section>
        @endif
    </div>
@endsection
