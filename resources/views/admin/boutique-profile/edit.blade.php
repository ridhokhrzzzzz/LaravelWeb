@extends('layouts.admin')

@section('title', 'Profil & Lokasi ' . config('atelier.brand_name') . ' — Admin')

@section('content')
    <div class="mb-6">
        <a href="{{ route('admin.portfolios.index') }}" class="text-xs font-semibold uppercase tracking-[0.14em] text-taupe transition hover:text-bronze">
            &larr; Kembali ke Portofolio
        </a>
        <h1 class="mt-2 font-serif text-3xl font-semibold text-charcoal sm:text-4xl">Profil &amp; Lokasi {{ config('atelier.brand_name') }}</h1>
        <p class="mt-1 text-sm text-taupe">Atur alamat lengkap, jam operasional, akun Instagram, dan peta interaktif Google Maps yang tampil di halaman pengunjung.</p>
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

    <form action="{{ route('admin.boutique-profile.update') }}" method="POST"
          class="max-w-3xl space-y-6 rounded-3xl border border-sand bg-white p-6 shadow-sm sm:p-8">
        @csrf
        @method('PUT')

        <div>
            <label for="boutique_address" class="block text-xs font-semibold uppercase tracking-[0.14em] text-taupe">
                Alamat Lengkap {{ config('atelier.brand_name') }}
            </label>
            <textarea
                id="boutique_address"
                name="boutique_address"
                rows="3"
                required
                class="mt-2 w-full rounded-xl border border-sand bg-ivory/60 px-4 py-3 text-sm leading-relaxed focus:border-bronze focus:bg-white focus:outline-none"
            >{{ old('boutique_address', $profile['boutique_address']) }}</textarea>
        </div>

        <div>
            <label for="boutique_hours" class="block text-xs font-semibold uppercase tracking-[0.14em] text-taupe">
                Jam Operasional &amp; Info Fitting
            </label>
            <input
                id="boutique_hours"
                type="text"
                name="boutique_hours"
                value="{{ old('boutique_hours', $profile['boutique_hours']) }}"
                required
                class="mt-2 w-full rounded-xl border border-sand bg-ivory/60 px-4 py-3 text-sm focus:border-bronze focus:bg-white focus:outline-none"
            >
        </div>

        <div class="grid gap-5 sm:grid-cols-2">
            <div>
                <label for="instagram_handle" class="block text-xs font-semibold uppercase tracking-[0.14em] text-taupe">
                    Username Instagram
                </label>
                <input
                    id="instagram_handle"
                    type="text"
                    name="instagram_handle"
                    value="{{ old('instagram_handle', $profile['instagram_handle']) }}"
                    required
                    placeholder="@alya_official29"
                    class="mt-2 w-full rounded-xl border border-sand bg-ivory/60 px-4 py-3 text-sm focus:border-bronze focus:bg-white focus:outline-none"
                >
            </div>

            <div>
                <label for="instagram_url" class="block text-xs font-semibold uppercase tracking-[0.14em] text-taupe">
                    Link Profil Instagram
                </label>
                <input
                    id="instagram_url"
                    type="url"
                    name="instagram_url"
                    value="{{ old('instagram_url', $profile['instagram_url']) }}"
                    required
                    class="mt-2 w-full rounded-xl border border-sand bg-ivory/60 px-4 py-3 text-sm focus:border-bronze focus:bg-white focus:outline-none"
                >
            </div>
        </div>

        <div>
            <label for="google_maps_url" class="block text-xs font-semibold uppercase tracking-[0.14em] text-taupe">
                Link Rute Google Maps
            </label>
            <input
                id="google_maps_url"
                type="url"
                name="google_maps_url"
                value="{{ old('google_maps_url', $profile['google_maps_url']) }}"
                required
                class="mt-2 w-full rounded-xl border border-sand bg-ivory/60 px-4 py-3 text-sm focus:border-bronze focus:bg-white focus:outline-none"
            >
        </div>

        <div>
            <label for="google_maps_embed_url" class="block text-xs font-semibold uppercase tracking-[0.14em] text-taupe">
                URL / Kode Iframe Embed Google Maps
            </label>
            <textarea
                id="google_maps_embed_url"
                name="google_maps_embed_url"
                rows="3"
                required
                class="mt-2 w-full rounded-xl border border-sand bg-ivory/60 px-4 py-3 text-xs leading-relaxed focus:border-bronze focus:bg-white focus:outline-none"
            >{{ old('google_maps_embed_url', $profile['google_maps_embed_url']) }}</textarea>
            <p class="mt-1.5 text-[11px] text-taupe">
                Anda dapat menempelkan URL embed langsung atau seluruh tag <code>&lt;iframe ...&gt;&lt;/iframe&gt;</code> dari Google Maps (atribut <code>src</code> akan diekstrak otomatis).
            </p>
        </div>

        <div class="pt-2">
            <button type="submit"
                    class="rounded-full bg-bronze px-7 py-3 text-xs font-semibold uppercase tracking-[0.14em] text-white shadow-sm transition hover:bg-bronze-dark">
                Simpan Profil &amp; Lokasi
            </button>
        </div>
    </form>
@endsection
