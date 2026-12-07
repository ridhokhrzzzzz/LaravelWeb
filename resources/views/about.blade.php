@extends('layouts.app')

@section('title', 'Tentang ' . config('atelier.brand_name') . ' — ' . config('atelier.tagline'))

@section('content')
    @php
        $waAboutUrl = \App\Models\Portfolio::whatsappLink('Halo ' . config('atelier.brand_name') . ', saya ingin mengetahui informasi lebih lanjut dan menjadwalkan konsultasi jahit custom.');
    @endphp

    {{-- Cerita Singkat Alya --}}
    <section class="border-b border-sand/70 bg-linen/30 py-16 sm:py-20">
        <div class="mx-auto max-w-4xl px-4 text-center sm:px-6 lg:px-8">
            <span class="inline-flex items-center gap-2 rounded-full border border-bronze/30 bg-white/80 px-4 py-1.5 text-[11px] font-semibold uppercase tracking-[0.2em] text-bronze">
                <span class="h-1.5 w-1.5 rounded-full bg-bronze"></span>
                Mengenal {{ config('atelier.brand_name') }}
            </span>

            <h1 class="mt-6 font-serif text-4xl font-semibold leading-tight text-charcoal sm:text-5xl">
                Cerita Singkat {{ config('atelier.brand_name') }}
            </h1>

            <p class="mt-6 text-base leading-relaxed text-taupe sm:text-lg">
                Berawal dari kehangatan rumah jahit rumahan di Prabumulih, {{ config('atelier.brand_name') }} hadir untuk mewujudkan busana impian Anda dengan sentuhan personal yang tulus dan ketelitian tinggi. Bagi kami, menjahit di ruang rumahan justru memberi keleluasaan lebih untuk mendengarkan setiap detail keinginan Anda secara langsung—mulai dari diskusi model, pemilihan bahan terbaik, pengukuran pola yang presisi mengikuti lekuk tubuh, hingga proses fitting yang nyaman dan santai. Dikerjakan satu per satu dari nol dengan standar kerapian modern dan detail payet tangan yang artistik, setiap busana dari {{ config('atelier.brand_name') }} dirancang agar terasa pas, nyaman dikenakan, dan istimewa di setiap momen berharga Anda.
            </p>

            <div class="mt-8 flex flex-wrap items-center justify-center gap-4">
                <a href="{{ route('gallery.index') }}"
                   class="inline-flex items-center gap-2 rounded-full bg-charcoal px-7 py-3.5 text-xs font-semibold uppercase tracking-[0.16em] text-ivory transition hover:bg-bronze">
                    Lihat Galeri Karya
                </a>
                <a href="{{ $waAboutUrl }}" target="_blank" rel="noopener noreferrer"
                   class="inline-flex items-center gap-2 rounded-full border border-bronze/40 bg-white px-7 py-3.5 text-xs font-semibold uppercase tracking-[0.16em] text-bronze transition hover:bg-bronze hover:text-white">
                    Konsultasi via WhatsApp
                </a>
            </div>
        </div>
    </section>

    {{-- 4 Pilar Filosofi ALYA --}}
    <section class="mx-auto max-w-7xl px-4 pt-16 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-2xl text-center">
            <p class="text-xs font-semibold uppercase tracking-[0.2em] text-bronze">Nilai Utama Kami</p>
            <h2 class="mt-2 font-serif text-3xl font-semibold text-charcoal sm:text-4xl">
                Filosofi Brand ALYA
            </h2>
        </div>

        @php
            $pillars = [
                [
                    'letter' => 'A',
                    'title' => 'Akurat',
                    'desc' => 'Pengukuran dan pemotongan pola yang presisi mengikuti lekuk serta proporsi tubuh Anda.',
                ],
                [
                    'letter' => 'L',
                    'title' => 'Lengkap',
                    'desc' => 'Melayani beragam kebutuhan busana custom, mulai dari kebaya akad, gaun pesta, seragam keluarga, hingga kurasi bahan.',
                ],
                [
                    'letter' => 'Y',
                    'title' => 'Yakin',
                    'desc' => 'Pendampingan konsultasi model dan sesi fitting yang teliti agar Anda tampil percaya diri tanpa ragu.',
                ],
                [
                    'letter' => 'A',
                    'title' => 'Artistik',
                    'desc' => 'Detail jahitan halus dan pemasangan payet tangan bernilai seni tinggi pada setiap helai busana.',
                ],
            ];
        @endphp

        <div class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($pillars as $pillar)
                <article class="flex flex-col rounded-2xl border border-sand bg-linen/70 p-6 shadow-xs transition hover:border-bronze/50 hover:bg-white">
                    <span class="font-serif text-5xl font-semibold leading-none text-bronze">
                        {{ $pillar['letter'] }}
                    </span>
                    <h3 class="mt-4 font-serif text-2xl font-semibold text-charcoal">
                        {{ $pillar['letter'] }} &mdash; {{ $pillar['title'] }}
                    </h3>
                    <p class="mt-2.5 text-sm leading-relaxed text-taupe">
                        {{ $pillar['desc'] }}
                    </p>
                </article>
            @endforeach
        </div>
    </section>

    {{-- Kartu Lokasi & Jadwal Fitting --}}
    <section class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
        <div class="overflow-hidden rounded-3xl border border-sand bg-white shadow-sm">
            <div class="grid items-stretch lg:grid-cols-12">
                <div class="flex flex-col justify-between p-6 sm:p-10 lg:col-span-5">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-[0.2em] text-bronze">Kunjungi {{ config('atelier.brand_name') }}</p>
                        <h2 class="mt-2 font-serif text-3xl font-semibold text-charcoal sm:text-4xl">
                            Lokasi &amp; Jadwal Fitting
                        </h2>

                        <dl class="mt-6 space-y-5 text-sm">
                            <div>
                                <dt class="text-[11px] font-semibold uppercase tracking-[0.14em] text-taupe">Alamat {{ config('atelier.brand_name') }}</dt>
                                <dd class="mt-1.5 leading-relaxed text-charcoal">
                                    {{ $boutique['boutique_address'] }}
                                </dd>
                            </div>

                            <div>
                                <dt class="text-[11px] font-semibold uppercase tracking-[0.14em] text-taupe">Jam Operasional &amp; Fitting</dt>
                                <dd class="mt-1.5 leading-relaxed text-charcoal">
                                    {{ $boutique['boutique_hours'] }}
                                </dd>
                            </div>
                        </dl>
                    </div>

                    <div class="mt-8 flex flex-col gap-3 sm:flex-row lg:flex-col xl:flex-row">
                        <a href="{{ $boutique['google_maps_url'] }}"
                           target="_blank"
                           rel="noopener noreferrer"
                           class="inline-flex items-center justify-center gap-2 rounded-full bg-bronze px-6 py-3 text-xs font-semibold uppercase tracking-[0.14em] text-white shadow-sm transition hover:bg-bronze-dark">
                            <svg class="h-4 w-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z"/>
                            </svg>
                            Buka Rute di Google Maps
                        </a>

                        <a href="{{ $boutique['instagram_url'] }}"
                           target="_blank"
                           rel="noopener noreferrer"
                           class="inline-flex items-center justify-center gap-2 rounded-full border border-bronze/40 bg-linen px-6 py-3 text-xs font-semibold uppercase tracking-[0.14em] text-bronze transition hover:bg-bronze hover:text-white">
                            <svg class="h-4 w-4 shrink-0" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M7.75 2h8.5A5.75 5.75 0 0 1 22 7.75v8.5A5.75 5.75 0 0 1 16.25 22h-8.5A5.75 5.75 0 0 1 2 16.25v-8.5A5.75 5.75 0 0 1 7.75 2Zm0 1.5A4.25 4.25 0 0 0 3.5 7.75v8.5a4.25 4.25 0 0 0 4.25 4.25h8.5a4.25 4.25 0 0 0 4.25-4.25v-8.5a4.25 4.25 0 0 0-4.25-4.25h-8.5Zm8.75 2.25a1 1 0 1 1 0 2 1 1 0 0 1 0-2ZM12 7a5 5 0 1 1 0 10 5 5 0 0 1 0-10Zm0 1.5a3.5 3.5 0 1 0 0 7 3.5 3.5 0 0 0 0-7Z"/>
                            </svg>
                            {{ $boutique['instagram_handle'] }}
                        </a>
                    </div>
                </div>

                <div class="border-t border-sand bg-linen/50 p-4 sm:p-6 lg:col-span-7 lg:border-l lg:border-t-0">
                    <div class="h-64 overflow-hidden rounded-2xl border border-sand bg-ivory sm:h-96">
                        <iframe
                            src="{{ $boutique['google_maps_embed_url'] }}"
                            title="Peta Lokasi {{ config('atelier.brand_name') }}"
                            class="h-full w-full border-0"
                            loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade"
                            allowfullscreen>
                        </iframe>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
