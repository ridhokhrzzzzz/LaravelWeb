@extends('layouts.admin')

@section('title', 'Arsip Karya Terhapus — Admin ' . config('atelier.brand_name'))

@section('content')
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div>
            <h1 class="font-serif text-3xl font-semibold text-charcoal sm:text-4xl">Arsip / Karya Terhapus</h1>
            <p class="mt-1 text-sm text-taupe">Karya yang dihapus sementara masih tersimpan aman. Anda dapat memulihkannya ke galeri atau menghapusnya secara permanen.</p>
        </div>

        <a href="{{ route('admin.portfolios.index') }}"
           class="inline-flex items-center justify-center rounded-full border border-sand bg-white px-5 py-2.5 text-xs font-semibold uppercase tracking-[0.14em] text-charcoal transition hover:border-bronze hover:text-bronze">
            &larr; Kembali ke Portofolio
        </a>
    </div>

    <div class="mt-8 overflow-hidden rounded-3xl border border-sand bg-white shadow-sm">
        @if ($portfolios->isNotEmpty())
            <div class="divide-y divide-sand/70">
                @foreach ($portfolios as $portfolio)
                    <div class="flex flex-col gap-4 p-5 sm:flex-row sm:items-center sm:justify-between">
                        <div class="flex items-center gap-4">
                            <div class="h-20 w-16 shrink-0 overflow-hidden rounded-xl border border-sand bg-linen">
                                <img
                                    src="{{ $portfolio->imageUrl() }}"
                                    alt="{{ $portfolio->title }}"
                                    class="h-full w-full object-cover opacity-80"
                                >
                            </div>

                            <div>
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="rounded-full bg-linen px-2.5 py-0.5 text-[10px] font-semibold uppercase tracking-[0.12em] text-bronze">
                                        {{ $portfolio->category?->name ?? '-' }}
                                    </span>
                                    <span class="text-[11px] text-taupe">
                                        Dihapus: {{ $portfolio->deleted_at?->timezone('Asia/Jakarta')->translatedFormat('d M Y, H:i') }} WIB
                                    </span>
                                </div>

                                <h2 class="mt-1.5 font-serif text-xl font-semibold text-charcoal">
                                    {{ $portfolio->title }}
                                </h2>
                                <p class="text-xs text-taupe">Kain: {{ $portfolio->fabric_type }}</p>
                            </div>
                        </div>

                        <div class="flex items-center gap-2 self-end sm:self-center">
                            <form action="{{ route('admin.portfolios.restore', $portfolio->id) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <button type="submit"
                                        class="rounded-xl border border-emerald-200 bg-emerald-50 px-3.5 py-2 text-xs font-semibold text-emerald-800 transition hover:bg-emerald-100">
                                    Pulihkan (Restore)
                                </button>
                            </form>

                            <form action="{{ route('admin.portfolios.force-delete', $portfolio->id) }}" method="POST"
                                  onsubmit="return confirm('Hapus permanen karya &quot;{{ addslashes($portfolio->title) }}&quot;? File foto juga akan dihapus dan tidak dapat dikembalikan.');">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="rounded-xl border border-red-200 bg-red-50 px-3.5 py-2 text-xs font-semibold text-red-700 transition hover:bg-red-100">
                                    Hapus Permanen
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
                Tidak ada karya di dalam arsip terhapus.
            </div>
        @endif
    </div>
@endsection
