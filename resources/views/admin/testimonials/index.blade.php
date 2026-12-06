@extends('layouts.admin')

@section('title', 'Kelola Testimoni — Admin ' . config('atelier.brand_name'))

@section('content')
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div>
            <h1 class="font-serif text-3xl font-semibold text-charcoal sm:text-4xl">Testimoni Pelanggan</h1>
            <p class="mt-1 text-sm text-taupe">Tambahkan ulasan pelanggan beserta foto hasil pakai opsional untuk ditampilkan di halaman Beranda.</p>
        </div>

        <a href="{{ route('admin.portfolios.index') }}"
           class="inline-flex items-center justify-center rounded-full border border-sand bg-white px-5 py-2.5 text-xs font-semibold uppercase tracking-[0.14em] text-charcoal transition hover:border-bronze hover:text-bronze">
            &larr; Kembali ke Portofolio
        </a>
    </div>

    <div class="mt-8 grid gap-8 lg:grid-cols-12 lg:items-start">
        {{-- Form Tambah Testimoni --}}
        <div class="lg:col-span-5">
            <div class="rounded-3xl border border-sand bg-white p-6 shadow-sm">
                <h2 class="font-serif text-2xl font-semibold text-charcoal">Tambah Testimoni</h2>
                <p class="mt-1 text-xs text-taupe">Isi detail pelanggan dan ulasan singkat hasil jahitan.</p>

                @if ($errors->any())
                    <div class="mt-4 rounded-xl border border-red-200 bg-red-50 p-3 text-xs text-red-800">
                        <ul class="list-disc space-y-1 pl-4">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('admin.testimonials.store') }}" method="POST" enctype="multipart/form-data" class="mt-5 space-y-4">
                    @csrf

                    <div>
                        <label for="customer_name" class="block text-xs font-semibold uppercase tracking-[0.14em] text-taupe">
                            Nama Pelanggan
                        </label>
                        <input
                            id="customer_name"
                            type="text"
                            name="customer_name"
                            value="{{ old('customer_name') }}"
                            required
                            placeholder="Contoh: Ibu Ratna Sari"
                            class="mt-1.5 w-full rounded-xl border border-sand bg-ivory/60 px-4 py-2.5 text-sm focus:border-bronze focus:bg-white focus:outline-none"
                        >
                    </div>

                    <div>
                        <label for="garment_type" class="block text-xs font-semibold uppercase tracking-[0.14em] text-taupe">
                            Jenis Baju yang Dijahit
                        </label>
                        <input
                            id="garment_type"
                            type="text"
                            name="garment_type"
                            value="{{ old('garment_type') }}"
                            required
                            placeholder="Contoh: Kebaya Akad Brokat Prancis"
                            class="mt-1.5 w-full rounded-xl border border-sand bg-ivory/60 px-4 py-2.5 text-sm focus:border-bronze focus:bg-white focus:outline-none"
                        >
                    </div>

                    <div>
                        <label for="review" class="block text-xs font-semibold uppercase tracking-[0.14em] text-taupe">
                            Ulasan Singkat
                        </label>
                        <textarea
                            id="review"
                            name="review"
                            rows="4"
                            required
                            placeholder="Tuliskan kesan pelanggan mengenai kenyamanan, ketepatan ukuran, atau detail jahitan..."
                            class="mt-1.5 w-full rounded-xl border border-sand bg-ivory/60 px-4 py-2.5 text-sm leading-relaxed focus:border-bronze focus:bg-white focus:outline-none"
                        >{{ old('review') }}</textarea>
                    </div>

                    <div>
                        <label for="photo" class="block text-xs font-semibold uppercase tracking-[0.14em] text-taupe">
                            Foto Hasil Pakai (Opsional)
                        </label>
                        <input
                            id="photo"
                            type="file"
                            name="photo"
                            accept=".jpg,.jpeg,.png,.webp,.svg"
                            class="mt-1.5 block w-full text-xs text-taupe file:mr-3 file:rounded-full file:border-0 file:bg-charcoal file:px-4 file:py-2 file:text-xs file:font-semibold file:text-ivory hover:file:bg-bronze"
                        >
                        <p class="mt-1.5 text-[11px] text-taupe">Format JPG, PNG, WEBP, atau SVG. Maksimal 4 MB.</p>
                    </div>

                    <button type="submit"
                            class="w-full rounded-full bg-charcoal px-6 py-3 text-xs font-semibold uppercase tracking-[0.14em] text-ivory transition hover:bg-bronze">
                        Simpan Testimoni
                    </button>
                </form>
            </div>
        </div>

        {{-- Daftar Testimoni --}}
        <div class="lg:col-span-7">
            <div class="overflow-hidden rounded-3xl border border-sand bg-white shadow-sm">
                @if ($testimonials->isNotEmpty())
                    <div class="divide-y divide-sand/70">
                        @foreach ($testimonials as $testimonial)
                            <div class="flex flex-col gap-4 p-5 sm:flex-row sm:items-start sm:justify-between">
                                <div class="flex items-start gap-4">
                                    @if ($testimonial->photoUrl())
                                        <div class="h-20 w-20 shrink-0 overflow-hidden rounded-xl border border-sand bg-linen">
                                            <img
                                                src="{{ $testimonial->photoUrl() }}"
                                                alt="{{ $testimonial->customer_name }}"
                                                class="h-full w-full object-cover"
                                            >
                                        </div>
                                    @endif

                                    <div>
                                        <p class="font-serif text-xl font-semibold text-charcoal">{{ $testimonial->customer_name }}</p>
                                        <p class="text-xs font-semibold uppercase tracking-[0.12em] text-bronze">{{ $testimonial->garment_type }}</p>
                                        <p class="mt-2 text-sm leading-relaxed text-taupe">&ldquo;{{ $testimonial->review }}&rdquo;</p>
                                    </div>
                                </div>

                                <form action="{{ route('admin.testimonials.destroy', $testimonial) }}" method="POST"
                                      onsubmit="return confirm('Hapus testimoni dari {{ addslashes($testimonial->customer_name) }}?');"
                                      class="self-end sm:self-start">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="rounded-xl border border-red-200 bg-red-50 px-3.5 py-2 text-xs font-semibold text-red-700 transition hover:bg-red-100">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        @endforeach
                    </div>

                    @if ($testimonials->hasPages())
                        <div class="border-t border-sand p-5">
                            {{ $testimonials->links() }}
                        </div>
                    @endif
                @else
                    <div class="p-12 text-center text-sm text-taupe">
                        Belum ada testimoni pelanggan yang ditambahkan.
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
