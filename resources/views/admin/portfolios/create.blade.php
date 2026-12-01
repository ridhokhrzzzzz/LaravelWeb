@extends('layouts.admin')

@section('title', 'Unggah Karya Baru — Admin ' . config('atelier.brand_name'))

@section('content')
    <div class="mb-6">
        <a href="{{ route('admin.portfolios.index') }}" class="text-xs font-semibold uppercase tracking-[0.14em] text-taupe transition hover:text-bronze">
            &larr; Kembali ke Daftar Portofolio
        </a>
        <h1 class="mt-2 font-serif text-3xl font-semibold text-charcoal sm:text-4xl">Unggah Karya Jahitan Baru</h1>
    </div>

    @if ($errors->any())
        <div class="mb-6 rounded-2xl border border-red-200 bg-red-50 p-4 text-xs text-red-800">
            <ul class="list-disc space-y-1 pl-4">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.portfolios.store') }}" method="POST" enctype="multipart/form-data"
          class="grid gap-8 rounded-3xl border border-sand bg-white p-6 shadow-sm sm:p-8 lg:grid-cols-12">
        @csrf

        <div class="space-y-5 lg:col-span-7">
            <div>
                <label for="title" class="block text-xs font-semibold uppercase tracking-[0.14em] text-taupe">
                    Judul Karya / Nama Baju
                </label>
                <input
                    id="title"
                    type="text"
                    name="title"
                    value="{{ old('title') }}"
                    required
                    placeholder="Contoh: Kebaya Kutubaru Brokat Emerald"
                    class="mt-2 w-full rounded-xl border border-sand bg-ivory/60 px-4 py-3 text-sm focus:border-bronze focus:bg-white focus:outline-none"
                >
            </div>

            <div class="grid gap-5 sm:grid-cols-2">
                <div>
                    <label for="category_id" class="block text-xs font-semibold uppercase tracking-[0.14em] text-taupe">
                        Kategori Busana
                    </label>
                    <select
                        id="category_id"
                        name="category_id"
                        required
                        class="mt-2 w-full rounded-xl border border-sand bg-ivory/60 px-4 py-3 text-sm focus:border-bronze focus:bg-white focus:outline-none"
                    >
                        <option value="">-- Pilih Kategori --</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" @selected((string) old('category_id') === (string) $category->id)>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="fabric_type" class="block text-xs font-semibold uppercase tracking-[0.14em] text-taupe">
                        Jenis Kain &amp; Material
                    </label>
                    <input
                        id="fabric_type"
                        type="text"
                        name="fabric_type"
                        value="{{ old('fabric_type') }}"
                        required
                        placeholder="Contoh: Sutra Organza &amp; Furing Katun"
                        class="mt-2 w-full rounded-xl border border-sand bg-ivory/60 px-4 py-3 text-sm focus:border-bronze focus:bg-white focus:outline-none"
                    >
                </div>
            </div>

            <div>
                <label for="description" class="block text-xs font-semibold uppercase tracking-[0.14em] text-taupe">
                    Deskripsi &amp; Detail Jahitan
                </label>
                <textarea
                    id="description"
                    name="description"
                    rows="6"
                    required
                    placeholder="Jelaskan potongan pola, detail aplikasi payet/bordir, kenyamanan furing, serta rekomendasi acara..."
                    class="mt-2 w-full rounded-xl border border-sand bg-ivory/60 px-4 py-3 text-sm leading-relaxed focus:border-bronze focus:bg-white focus:outline-none"
                >{{ old('description') }}</textarea>
            </div>

            <label class="flex items-center gap-3 rounded-2xl border border-sand bg-ivory/60 p-4">
                <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured'))
                       class="h-4 w-4 rounded border-sand text-bronze focus:ring-bronze">
                <div>
                    <span class="block text-sm font-semibold text-charcoal">Tampilkan sebagai Karya Unggulan</span>
                    <span class="block text-xs text-taupe">Karya unggulan diprioritaskan tampil di halaman Beranda.</span>
                </div>
            </label>
        </div>

        <div class="flex flex-col justify-between space-y-6 lg:col-span-5">
            <div>
                <label for="image" class="block text-xs font-semibold uppercase tracking-[0.14em] text-taupe">
                    Foto Hasil Jahitan
                </label>
                <div class="mt-2 overflow-hidden rounded-2xl border-2 border-dashed border-sand bg-ivory/60 p-4 text-center">
                    <div id="preview-box" class="mb-4 hidden aspect-[4/5] overflow-hidden rounded-xl bg-linen">
                        <img id="preview-img" src="#" alt="Preview foto" class="h-full w-full object-cover">
                    </div>
                    <input
                        id="image"
                        type="file"
                        name="image"
                        accept=".jpg,.jpeg,.png,.webp,.svg"
                        required
                        class="block w-full text-xs text-taupe file:mr-4 file:rounded-full file:border-0 file:bg-charcoal file:px-4 file:py-2 file:text-xs file:font-semibold file:text-ivory hover:file:bg-bronze"
                    >
                    <p class="mt-2.5 text-[11px] text-taupe">Format JPG, PNG, WEBP, atau SVG. Maksimal 4 MB.</p>
                </div>
            </div>

            <div class="flex items-center justify-end gap-3 border-t border-sand pt-6">
                <a href="{{ route('admin.portfolios.index') }}"
                   class="rounded-full border border-sand px-6 py-3 text-xs font-semibold uppercase tracking-[0.12em] text-charcoal transition hover:border-bronze">
                    Batal
                </a>
                <button type="submit"
                        class="rounded-full bg-charcoal px-7 py-3 text-xs font-semibold uppercase tracking-[0.14em] text-ivory transition hover:bg-bronze">
                    Simpan Karya
                </button>
            </div>
        </div>
    </form>

    <script>
        document.getElementById('image')?.addEventListener('change', function (event) {
            const file = event.target.files?.[0];
            if (!file) {
                return;
            }
            const reader = new FileReader();
            reader.onload = function (e) {
                document.getElementById('preview-img').src = e.target.result;
                document.getElementById('preview-box').classList.remove('hidden');
            };
            reader.readAsDataURL(file);
        });
    </script>
@endsection
