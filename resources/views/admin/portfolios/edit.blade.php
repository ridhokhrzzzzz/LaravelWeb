@extends('layouts.admin')

@section('title', 'Edit Karya — Admin ' . config('atelier.brand_name'))

@section('content')
    <div class="mb-6">
        <a href="{{ route('admin.portfolios.index') }}" class="text-xs font-semibold uppercase tracking-[0.14em] text-taupe transition hover:text-bronze">
            &larr; Kembali ke Daftar Portofolio
        </a>
        <h1 class="mt-2 font-serif text-3xl font-semibold text-charcoal sm:text-4xl">Edit Karya: {{ $portfolio->title }}</h1>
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

    <form action="{{ route('admin.portfolios.update', $portfolio) }}" method="POST" enctype="multipart/form-data"
          class="grid gap-8 rounded-3xl border border-sand bg-white p-6 shadow-sm sm:p-8 lg:grid-cols-12">
        @csrf
        @method('PUT')

        <div class="space-y-5 lg:col-span-7">
            <div>
                <label for="title" class="block text-xs font-semibold uppercase tracking-[0.14em] text-taupe">
                    Judul Karya / Nama Baju
                </label>
                <input
                    id="title"
                    type="text"
                    name="title"
                    value="{{ old('title', $portfolio->title) }}"
                    required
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
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" @selected((string) old('category_id', $portfolio->category_id) === (string) $category->id)>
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
                        value="{{ old('fabric_type', $portfolio->fabric_type) }}"
                        required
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
                    class="mt-2 w-full rounded-xl border border-sand bg-ivory/60 px-4 py-3 text-sm leading-relaxed focus:border-bronze focus:bg-white focus:outline-none"
                >{{ old('description', $portfolio->description) }}</textarea>
            </div>

            <label class="flex items-center gap-3 rounded-2xl border border-sand bg-ivory/60 p-4">
                <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $portfolio->is_featured))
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
                    Foto Hasil Jahitan (Opsional jika ingin mengganti)
                </label>
                <div class="mt-2 overflow-hidden rounded-2xl border border-sand bg-ivory/60 p-4 text-center">
                    <div class="mb-4 aspect-[4/5] overflow-hidden rounded-xl bg-linen">
                        <img id="preview-img" src="{{ $portfolio->imageUrl() }}" alt="{{ $portfolio->title }}" class="h-full w-full object-cover">
                    </div>
                    <input
                        id="image"
                        type="file"
                        name="image"
                        accept=".jpg,.jpeg,.png,.webp,.svg"
                        class="block w-full text-xs text-taupe file:mr-4 file:rounded-full file:border-0 file:bg-charcoal file:px-4 file:py-2 file:text-xs file:font-semibold file:text-ivory hover:file:bg-bronze"
                    >
                    <p class="mt-2.5 text-[11px] text-taupe">Kosongkan bila tetap menggunakan foto saat ini. Maksimal 4 MB.</p>
                </div>
            </div>

            <div class="flex items-center justify-end gap-3 border-t border-sand pt-6">
                <a href="{{ route('admin.portfolios.index') }}"
                   class="rounded-full border border-sand px-6 py-3 text-xs font-semibold uppercase tracking-[0.12em] text-charcoal transition hover:border-bronze">
                    Batal
                </a>
                <button type="submit"
                        class="rounded-full bg-charcoal px-7 py-3 text-xs font-semibold uppercase tracking-[0.14em] text-ivory transition hover:bg-bronze">
                    Simpan Perubahan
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
            };
            reader.readAsDataURL(file);
        });
    </script>
@endsection
