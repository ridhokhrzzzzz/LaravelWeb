@extends('layouts.app')

@section('title', 'Galeri Karya — ' . config('atelier.brand_name'))

@section('content')
    <section class="border-b border-sand/80 bg-linen/50 py-12 sm:py-16">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col justify-between gap-6 lg:flex-row lg:items-end">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-[0.2em] text-bronze">Katalog &amp; Portofolio</p>
                    <h1 class="mt-2 font-serif text-4xl font-semibold text-charcoal sm:text-5xl">
                        {{ $activeCategory ? $activeCategory->name : 'Galeri Karya Jahit Custom' }}
                    </h1>
                    <p class="mt-3 max-w-2xl text-sm leading-relaxed text-taupe">
                        Pilih kategori busana atau cari berdasarkan jenis kain untuk melihat contoh hasil jahitan yang pernah kami kerjakan.
                    </p>
                </div>

                <form action="{{ route('gallery.index') }}" method="GET" class="flex w-full max-w-md items-center gap-2">
                    @if ($activeCategorySlug !== '')
                        <input type="hidden" name="kategori" value="{{ $activeCategorySlug }}">
                    @endif
                    <div class="relative flex-1">
                        <input
                            type="text"
                            name="q"
                            value="{{ $search }}"
                            placeholder="Cari judul baju atau jenis kain..."
                            class="w-full rounded-full border border-sand bg-white px-5 py-2.5 pr-10 text-sm text-charcoal placeholder:text-taupe/70 focus:border-bronze focus:outline-none"
                        >
                        @if ($search !== '')
                            <a href="{{ route('gallery.index', array_filter(['kategori' => $activeCategorySlug ?: null])) }}"
                               title="Hapus pencarian"
                               class="absolute right-3.5 top-1/2 -translate-y-1/2 text-taupe hover:text-charcoal">
                                &times;
                            </a>
                        @endif
                    </div>
                    <button type="submit"
                            class="rounded-full bg-charcoal px-5 py-2.5 text-xs font-semibold uppercase tracking-[0.14em] text-ivory transition hover:bg-bronze">
                        Cari
                    </button>
                </form>
            </div>

            {{-- Category Filter Pills --}}
            <div class="mt-8 flex flex-wrap items-center gap-2.5">
                <a href="{{ route('gallery.index', array_filter(['q' => $search ?: null])) }}"
                   class="inline-flex items-center gap-2 rounded-full border px-4 py-2 text-xs font-semibold transition {{ $activeCategorySlug === '' ? 'border-charcoal bg-charcoal text-ivory' : 'border-sand bg-white/80 text-charcoal hover:border-bronze hover:text-bronze' }}">
                    <span>Semua Karya</span>
                </a>

                @foreach ($categories as $category)
                    @php
                        $isActive = $activeCategorySlug === $category->slug;
                    @endphp
                    <a href="{{ route('gallery.index', array_filter(['kategori' => $category->slug, 'q' => $search ?: null])) }}"
                       class="inline-flex items-center gap-2 rounded-full border px-4 py-2 text-xs font-semibold transition {{ $isActive ? 'border-charcoal bg-charcoal text-ivory' : 'border-sand bg-white/80 text-charcoal hover:border-bronze hover:text-bronze' }}">
                        <span>{{ $category->name }}</span>
                        <span class="rounded-full px-1.5 py-0.5 text-[10px] {{ $isActive ? 'bg-white/20 text-ivory' : 'bg-linen text-taupe' }}">
                            {{ $category->portfolios_count }}
                        </span>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
        @if ($portfolios->isNotEmpty())
            <div class="mb-6 flex items-center justify-between text-xs text-taupe">
                <p>
                    Menampilkan <span class="font-semibold text-charcoal">{{ $portfolios->count() }}</span> dari
                    <span class="font-semibold text-charcoal">{{ $portfolios->total() }}</span> karya
                    @if ($activeCategory)
                        pada kategori <span class="font-semibold text-charcoal">{{ $activeCategory->name }}</span>
                    @endif
                    @if ($search !== '')
                        untuk kata kunci &ldquo;<span class="font-semibold text-charcoal">{{ $search }}</span>&rdquo;
                    @endif
                </p>
            </div>

            <div class="grid gap-7 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($portfolios as $portfolio)
                    <x-portfolio-card :portfolio="$portfolio" />
                @endforeach
            </div>

            @if ($portfolios->hasPages())
                <div class="mt-12">
                    {{ $portfolios->links() }}
                </div>
            @endif
        @else
            <div class="rounded-3xl border border-dashed border-sand bg-white/80 px-6 py-16 text-center">
                <p class="font-serif text-2xl font-semibold text-charcoal">Belum ada karya yang sesuai</p>
                <p class="mx-auto mt-2 max-w-md text-sm text-taupe">
                    Coba pilih kategori lain atau reset filter pencarian untuk melihat koleksi jahitan custom kami.
                </p>
                <a href="{{ route('gallery.index') }}"
                   class="mt-6 inline-flex items-center rounded-full bg-charcoal px-6 py-2.5 text-xs font-semibold uppercase tracking-[0.14em] text-ivory transition hover:bg-bronze">
                    Tampilkan Semua Karya
                </a>
            </div>
        @endif
    </section>
@endsection
