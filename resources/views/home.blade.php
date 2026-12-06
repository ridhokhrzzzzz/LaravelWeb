@extends('layouts.app')

@section('title', config('atelier.brand_name') . ' — Portofolio & Jasa Jahit Custom Bespoke')

@section('content')
    @php
        $heroShowcase = $featuredPortfolios->first();
    @endphp

    {{-- Hero Section --}}
    <section class="relative overflow-hidden border-b border-sand/70 bg-gradient-to-b from-linen/70 via-ivory to-ivory">
        <div class="mx-auto grid max-w-7xl items-center gap-12 px-4 py-16 sm:px-6 lg:grid-cols-12 lg:px-8 lg:py-24">
            <div class="lg:col-span-7">
                <span class="inline-flex items-center gap-2 rounded-full border border-bronze/30 bg-white/70 px-4 py-1.5 text-[11px] font-semibold uppercase tracking-[0.2em] text-bronze">
                    <span class="h-1.5 w-1.5 rounded-full bg-bronze"></span>
                    Bespoke Tailoring Atelier
                </span>

                <h1 class="mt-6 font-serif text-4xl font-semibold leading-[1.12] tracking-tight text-charcoal sm:text-5xl lg:text-6xl">
                    Jahitan Presisi untuk Setiap Siluet &amp; Momen Berharga Anda
                </h1>

                <p class="mt-6 max-w-2xl text-base leading-relaxed text-taupe sm:text-lg">
                    Dari kebaya akad berpayet tangan, setelan jas wool half-canvas, hingga gaun pesta dan batik tulis sanggit—setiap busana dirancang dari nol mengikuti proporsi tubuh Anda dengan kurasi kain terbaik.
                </p>

                <div class="mt-9 flex flex-wrap items-center gap-4">
                    <a href="{{ route('gallery.index') }}"
                       class="inline-flex items-center gap-2.5 rounded-full bg-charcoal px-7 py-3.5 text-xs font-semibold uppercase tracking-[0.16em] text-ivory shadow-sm transition hover:bg-bronze">
                        Jelajahi Galeri Karya
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3"/>
                        </svg>
                    </a>

                    <a href="{{ $waHeroUrl }}" target="_blank" rel="noopener noreferrer"
                       class="inline-flex items-center gap-2.5 rounded-full border border-charcoal/25 bg-white/80 px-7 py-3.5 text-xs font-semibold uppercase tracking-[0.16em] text-charcoal transition hover:border-bronze hover:text-bronze">
                        Konsultasi WhatsApp
                    </a>
                </div>

                <dl class="mt-12 grid grid-cols-3 gap-6 border-t border-sand pt-8">
                    <div>
                        <dt class="text-xs uppercase tracking-[0.14em] text-taupe">Karya Terkurasi</dt>
                        <dd class="mt-1 font-serif text-3xl font-semibold text-charcoal">{{ $totalPortfolios }}+</dd>
                    </div>
                    <div>
                        <dt class="text-xs uppercase tracking-[0.14em] text-taupe">Titik Pengukuran</dt>
                        <dd class="mt-1 font-serif text-3xl font-semibold text-charcoal">18+</dd>
                    </div>
                    <div>
                        <dt class="text-xs uppercase tracking-[0.14em] text-taupe">Sesi Fitting</dt>
                        <dd class="mt-1 font-serif text-3xl font-semibold text-charcoal">2&times; Privat</dd>
                    </div>
                </dl>
            </div>

            <div class="lg:col-span-5">
                @if ($heroShowcase)
                    <a href="{{ route('gallery.show', $heroShowcase) }}"
                       class="group relative block overflow-hidden rounded-3xl border border-sand bg-white p-3 shadow-xl transition hover:-translate-y-1">
                        <div class="aspect-[4/5] overflow-hidden rounded-2xl bg-linen">
                            <img
                                src="{{ $heroShowcase->imageUrl() }}"
                                alt="{{ $heroShowcase->title }}"
                                class="h-full w-full object-cover transition duration-700 group-hover:scale-105"
                            >
                        </div>
                        <div class="flex items-center justify-between px-3 pb-2 pt-4">
                            <div>
                                <p class="text-[10px] font-semibold uppercase tracking-[0.18em] text-bronze">
                                    Sorotan Koleksi · {{ $heroShowcase->category?->name }}
                                </p>
                                <p class="mt-1 font-serif text-xl font-semibold text-charcoal">
                                    {{ $heroShowcase->title }}
                                </p>
                            </div>
                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full border border-sand text-charcoal transition group-hover:border-bronze group-hover:bg-bronze group-hover:text-ivory">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3"/>
                                </svg>
                            </span>
                        </div>
                    </a>
                @endif
            </div>
        </div>
    </section>

    {{-- Category Quick Browse --}}
    <section class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.2em] text-bronze">Layanan Spesialisasi</p>
                <h2 class="mt-2 font-serif text-3xl font-semibold text-charcoal sm:text-4xl">
                    Kategori Busana Custom
                </h2>
            </div>
            <a href="{{ route('gallery.index') }}" class="text-xs font-semibold uppercase tracking-[0.16em] text-charcoal underline decoration-bronze/60 underline-offset-4 hover:text-bronze">
                Lihat Semua Kategori
            </a>
        </div>

        <div class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-5">
            @foreach ($categories as $category)
                <a href="{{ route('gallery.index', ['kategori' => $category->slug]) }}"
                   class="group flex flex-col justify-between rounded-2xl border border-sand bg-white/80 p-5 transition hover:-translate-y-0.5 hover:border-bronze/60 hover:shadow-md">
                    <div class="flex items-center justify-between">
                        <span class="flex h-9 w-9 items-center justify-center rounded-full bg-linen font-serif text-sm font-semibold text-bronze transition group-hover:bg-bronze group-hover:text-ivory">
                            {{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}
                        </span>
                        <span class="rounded-full bg-ivory px-2.5 py-0.5 text-[11px] font-medium text-taupe">
                            {{ $category->portfolios_count }} karya
                        </span>
                    </div>
                    <h3 class="mt-6 font-serif text-xl font-semibold text-charcoal transition group-hover:text-bronze">
                        {{ $category->name }}
                    </h3>
                </a>
            @endforeach
        </div>
    </section>

    {{-- Featured Works --}}
    <section class="border-y border-sand/70 bg-linen/45 py-16 sm:py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-[0.2em] text-bronze">Portofolio Pilihan</p>
                    <h2 class="mt-2 font-serif text-3xl font-semibold text-charcoal sm:text-4xl">
                        Karya Unggulan Atelier
                    </h2>
                    <p class="mt-2 max-w-xl text-sm text-taupe">
                        Hasil jahitan custom pilihan dengan detail konstruksi rapi, pemilihan bahan premium, dan sentuhan akhir tangan.
                    </p>
                </div>
                <a href="{{ route('gallery.index') }}"
                   class="inline-flex items-center gap-2 rounded-full border border-charcoal/25 bg-white px-5 py-2.5 text-xs font-semibold uppercase tracking-[0.14em] text-charcoal transition hover:border-bronze hover:text-bronze">
                    Buka Seluruh Galeri
                </a>
            </div>

            @if ($featuredPortfolios->isNotEmpty())
                <div class="mt-10 grid gap-7 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($featuredPortfolios as $portfolio)
                        <x-portfolio-card :portfolio="$portfolio" />
                    @endforeach
                </div>

                @if ($featuredPortfolios->hasPages())
                    <div class="mt-10">
                        {{ $featuredPortfolios->links() }}
                    </div>
                @endif
            @else
                <div class="mt-10 rounded-2xl border border-dashed border-sand bg-white/70 p-12 text-center text-sm text-taupe">
                    Belum ada karya unggulan yang ditandai. Silakan tambahkan karya melalui Panel Admin.
                </div>
            @endif
        </div>
    </section>

    {{-- Bespoke Process --}}
    <section id="proses-jahit" class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8 lg:py-20">
        <div class="mx-auto max-w-2xl text-center">
            <p class="text-xs font-semibold uppercase tracking-[0.2em] text-bronze">Pengalaman Bespoke</p>
            <h2 class="mt-2 font-serif text-3xl font-semibold text-charcoal sm:text-4xl">
                Tahapan Pengerjaan Jahit Custom
            </h2>
            <p class="mt-3 text-sm leading-relaxed text-taupe">
                Setiap pesanan dikerjakan satu per satu dengan perhatian penuh agar busana terasa menyatu dengan karakter dan postur pemakainya.
            </p>
        </div>

        <div class="mt-12 grid gap-6 md:grid-cols-4">
            @php
                $steps = [
                    ['num' => '01', 'title' => 'Konsultasi & Kurasi Kain', 'desc' => 'Diskusikan referensi model, acara, serta pemilihan kain terbaik sesuai iklim dan kenyamanan Anda.'],
                    ['num' => '02', 'title' => 'Pengukuran Anatomis', 'desc' => 'Pengambilan 18+ titik ukuran tubuh dan postur untuk membangun pola personal yang akurat.'],
                    ['num' => '03', 'title' => 'Sesi Fitting & Koreksi', 'desc' => 'Dua kali sesi fitting untuk menyempurnakan garis bahu, lingkar pinggang, dan jatuh kain.'],
                    ['num' => '04', 'title' => 'Finishing & Serah Terima', 'desc' => 'Penyelesaian detail jahit tangan, penyetrikaan uap, serta pengecekan kualitas akhir.'],
                ];
            @endphp

            @foreach ($steps as $step)
                <div class="rounded-2xl border border-sand bg-white/80 p-6">
                    <span class="font-serif text-3xl font-semibold text-bronze">{{ $step['num'] }}</span>
                    <h3 class="mt-4 font-serif text-xl font-semibold text-charcoal">{{ $step['title'] }}</h3>
                    <p class="mt-2.5 text-sm leading-relaxed text-taupe">{{ $step['desc'] }}</p>
                </div>
            @endforeach
        </div>
    </section>

    {{-- Interactive Cost Estimator --}}
    <x-cost-estimator />

    {{-- Customer Testimonials --}}
    @if ($testimonials->isNotEmpty())
        <section class="border-t border-sand/70 bg-linen/45 py-16 sm:py-20">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="mx-auto max-w-2xl text-center">
                    <p class="text-xs font-semibold uppercase tracking-[0.2em] text-bronze">Cerita Pelanggan</p>
                    <h2 class="mt-2 font-serif text-3xl font-semibold text-charcoal sm:text-4xl">
                        Testimoni Hasil Jahitan
                    </h2>
                    <p class="mt-3 text-sm leading-relaxed text-taupe">
                        Pengalaman para pelanggan yang memercayakan busana custom mereka di {{ config('atelier.brand_name') }}.
                    </p>
                </div>

                <div class="mt-10 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                    @foreach ($testimonials as $testimonial)
                        <article class="flex flex-col justify-between rounded-2xl border border-sand bg-white/90 p-6 shadow-sm">
                            <div>
                                @if ($testimonial->photoUrl())
                                    <div class="mb-5 aspect-[4/3] overflow-hidden rounded-xl border border-sand/70 bg-linen">
                                        <img
                                            src="{{ $testimonial->photoUrl() }}"
                                            alt="Hasil pakai {{ $testimonial->garment_type }} oleh {{ $testimonial->customer_name }}"
                                            loading="lazy"
                                            class="h-full w-full object-cover"
                                        >
                                    </div>
                                @endif

                                <p class="font-serif text-lg italic leading-relaxed text-charcoal/90">
                                    &ldquo;{{ $testimonial->review }}&rdquo;
                                </p>
                            </div>

                            <div class="mt-5 border-t border-sand/70 pt-4">
                                <p class="text-sm font-semibold text-charcoal">{{ $testimonial->customer_name }}</p>
                                <p class="mt-0.5 text-xs font-medium text-bronze">{{ $testimonial->garment_type }}</p>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- Bottom Consultation CTA --}}
    <section class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="relative overflow-hidden rounded-3xl bg-charcoal px-6 py-14 text-ivory sm:px-12 lg:flex lg:items-center lg:justify-between">
            <div class="max-w-xl">
                <p class="text-xs font-semibold uppercase tracking-[0.2em] text-bronze">Jadwalkan Konsultasi</p>
                <h2 class="mt-2 font-serif text-3xl font-semibold sm:text-4xl">
                    Siap Mewujudkan Busana Impian Anda?
                </h2>
                <p class="mt-3 text-sm leading-relaxed text-ivory/75">
                    Kirimkan inspirasi desain atau pilih karya dari galeri kami, lalu diskusikan langsung bersama tim penjahit kami melalui WhatsApp.
                </p>
            </div>
            <div class="mt-8 flex flex-wrap gap-4 lg:mt-0">
                <a href="{{ $waHeroUrl }}" target="_blank" rel="noopener noreferrer"
                   class="inline-flex items-center gap-2 rounded-full bg-bronze px-7 py-3.5 text-xs font-semibold uppercase tracking-[0.16em] text-ivory transition hover:bg-bronze-dark">
                    Chat via WhatsApp
                </a>
                <a href="{{ route('gallery.index') }}"
                   class="inline-flex items-center gap-2 rounded-full border border-ivory/30 px-7 py-3.5 text-xs font-semibold uppercase tracking-[0.16em] text-ivory transition hover:bg-ivory/10">
                    Lihat Galeri
                </a>
            </div>
        </div>
    </section>
@endsection
