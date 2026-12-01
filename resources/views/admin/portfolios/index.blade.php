@extends('layouts.admin')

@section('title', 'Kelola Portofolio — Admin ' . config('atelier.brand_name'))

@section('content')
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div>
            <h1 class="font-serif text-3xl font-semibold text-charcoal sm:text-4xl">Manajemen Portofolio Jahitan</h1>
            <p class="mt-1 text-sm text-taupe">Unggah foto hasil jahitan baru, perbarui detail kain, atau kelola kategori busana.</p>
        </div>
        <a href="{{ route('admin.portfolios.create') }}"
           class="inline-flex items-center justify-center gap-2 rounded-full bg-charcoal px-6 py-3 text-xs font-semibold uppercase tracking-[0.14em] text-ivory shadow-sm transition hover:bg-bronze">
            <span>+ Unggah Karya Baru</span>
        </a>
    </div>

    {{-- Summary Stats --}}
    <div class="mt-7 grid gap-4 sm:grid-cols-3">
        <div class="rounded-2xl border border-sand bg-white p-5">
            <p class="text-xs font-semibold uppercase tracking-[0.14em] text-taupe">Total Karya</p>
            <p class="mt-2 font-serif text-3xl font-semibold text-charcoal">{{ $stats['total_portfolios'] }}</p>
        </div>
        <div class="rounded-2xl border border-sand bg-white p-5">
            <p class="text-xs font-semibold uppercase tracking-[0.14em] text-taupe">Karya Unggulan</p>
            <p class="mt-2 font-serif text-3xl font-semibold text-bronze">{{ $stats['featured_portfolios'] }}</p>
        </div>
        <div class="rounded-2xl border border-sand bg-white p-5">
            <p class="text-xs font-semibold uppercase tracking-[0.14em] text-taupe">Total Kategori</p>
            <p class="mt-2 font-serif text-3xl font-semibold text-charcoal">{{ $stats['total_categories'] }}</p>
        </div>
    </div>

    <div class="mt-8 grid gap-8 lg:grid-cols-12 lg:items-start">
        {{-- Portfolios Table --}}
        <div class="lg:col-span-8">
            <div class="rounded-3xl border border-sand bg-white shadow-sm">
                <div class="border-b border-sand p-5">
                    <form action="{{ route('admin.portfolios.index') }}" method="GET" class="flex flex-col gap-3 sm:flex-row">
                        <input
                            type="text"
                            name="q"
                            value="{{ $search }}"
                            placeholder="Cari judul atau jenis kain..."
                            class="flex-1 rounded-xl border border-sand bg-ivory/60 px-4 py-2 text-sm focus:border-bronze focus:bg-white focus:outline-none"
                        >
                        <select name="kategori"
                                class="rounded-xl border border-sand bg-ivory/60 px-4 py-2 text-sm focus:border-bronze focus:bg-white focus:outline-none">
                            <option value="">Semua Kategori</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->slug }}" @selected($categoryFilter === $category->slug)>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        <button type="submit"
                                class="rounded-xl bg-charcoal px-5 py-2 text-xs font-semibold uppercase tracking-[0.12em] text-ivory transition hover:bg-bronze">
                            Filter
                        </button>
                    </form>
                </div>

                @if ($portfolios->isNotEmpty())
                    <div class="divide-y divide-sand/70">
                        @foreach ($portfolios as $portfolio)
                            <div class="flex flex-col gap-4 p-5 sm:flex-row sm:items-center sm:justify-between">
                                <div class="flex items-center gap-4">
                                    <a href="{{ route('gallery.show', $portfolio) }}" target="_blank" rel="noopener noreferrer"
                                       class="h-20 w-16 shrink-0 overflow-hidden rounded-xl border border-sand bg-linen">
                                        <img
                                            src="{{ $portfolio->imageUrl() }}"
                                            alt="{{ $portfolio->title }}"
                                            class="h-full w-full object-cover"
                                        >
                                    </a>

                                    <div>
                                        <div class="flex flex-wrap items-center gap-2">
                                            <span class="rounded-full bg-linen px-2.5 py-0.5 text-[10px] font-semibold uppercase tracking-[0.12em] text-bronze">
                                                {{ $portfolio->category?->name ?? '-' }}
                                            </span>
                                            @if ($portfolio->is_featured)
                                                <span class="rounded-full bg-charcoal px-2.5 py-0.5 text-[10px] font-semibold uppercase tracking-[0.12em] text-ivory">
                                                    Unggulan
                                                </span>
                                            @endif
                                        </div>

                                        <h2 class="mt-1.5 font-serif text-xl font-semibold text-charcoal">
                                            {{ $portfolio->title }}
                                        </h2>
                                        <p class="text-xs text-taupe">Kain: {{ $portfolio->fabric_type }}</p>
                                    </div>
                                </div>

                                <div class="flex items-center gap-2 self-end sm:self-center">
                                    <a href="{{ route('admin.portfolios.edit', $portfolio) }}"
                                       class="rounded-xl border border-sand bg-ivory px-3.5 py-2 text-xs font-semibold text-charcoal transition hover:border-bronze hover:text-bronze">
                                        Edit
                                    </a>

                                    <form action="{{ route('admin.portfolios.destroy', $portfolio) }}" method="POST"
                                          onsubmit="return confirm('Hapus karya &quot;{{ addslashes($portfolio->title) }}&quot; beserta fotonya?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="rounded-xl border border-red-200 bg-red-50 px-3.5 py-2 text-xs font-semibold text-red-700 transition hover:bg-red-100">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    @if ($portfolios->hasPages())
                        <div class="border-t border-sand p-5">
                            {{ $portfolios->links() }}
                        </div>
                    @endif
                @else
                    <div class="p-12 text-center text-sm text-taupe">
                        Belum ada karya yang ditemukan. Klik <strong>+ Unggah Karya Baru</strong> untuk menambahkan portofolio pertama Anda.
                    </div>
                @endif
            </div>
        </div>

        {{-- Category Manager --}}
        <div class="lg:col-span-4">
            <div class="rounded-3xl border border-sand bg-white p-6 shadow-sm">
                <h2 class="font-serif text-2xl font-semibold text-charcoal">Kelola Kategori</h2>
                <p class="mt-1 text-xs text-taupe">Tambahkan kategori busana baru untuk filter di halaman Galeri.</p>

                <form action="{{ route('admin.categories.store') }}" method="POST" class="mt-4 flex gap-2">
                    @csrf
                    <input
                        type="text"
                        name="name"
                        value="{{ old('name') }}"
                        required
                        placeholder="Nama kategori baru..."
                        class="flex-1 rounded-xl border border-sand bg-ivory/60 px-3.5 py-2 text-sm focus:border-bronze focus:bg-white focus:outline-none"
                    >
                    <button type="submit"
                            class="rounded-xl bg-bronze px-4 py-2 text-xs font-semibold text-ivory transition hover:bg-bronze-dark">
                        Tambah
                    </button>
                </form>

                @error('name')
                    <p class="mt-2 text-xs text-red-600">{{ $message }}</p>
                @enderror

                <ul class="mt-5 divide-y divide-sand/60">
                    @foreach ($categories as $category)
                        <li class="flex items-center justify-between py-2.5 text-sm">
                            <div>
                                <span class="font-medium text-charcoal">{{ $category->name }}</span>
                                <span class="ml-1.5 text-xs text-taupe">({{ $category->portfolios_count }})</span>
                            </div>

                            @if ($category->portfolios_count === 0)
                                <form action="{{ route('admin.categories.destroy', $category) }}" method="POST"
                                      onsubmit="return confirm('Hapus kategori {{ addslashes($category->name) }}?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-xs font-medium text-red-600 hover:underline">
                                        Hapus
                                    </button>
                                </form>
                            @endif
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
@endsection
