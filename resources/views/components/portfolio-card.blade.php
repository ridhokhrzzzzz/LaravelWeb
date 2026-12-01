@props(['portfolio'])

<article class="group flex flex-col overflow-hidden rounded-2xl border border-sand/90 bg-white/80 shadow-sm transition duration-300 hover:-translate-y-1 hover:border-bronze/50 hover:shadow-lg">
    <a href="{{ route('gallery.show', $portfolio) }}" class="relative block aspect-[4/5] overflow-hidden bg-linen">
        <img
            src="{{ $portfolio->imageUrl() }}"
            alt="{{ $portfolio->title }}"
            loading="lazy"
            class="h-full w-full object-cover transition duration-500 group-hover:scale-105"
        >
        <div class="pointer-events-none absolute inset-0 bg-gradient-to-t from-charcoal/25 via-transparent to-transparent opacity-0 transition duration-300 group-hover:opacity-100"></div>

        @if ($portfolio->is_featured)
            <span class="absolute left-3.5 top-3.5 inline-flex items-center gap-1.5 rounded-full bg-charcoal/90 px-3 py-1 text-[10px] font-semibold uppercase tracking-[0.16em] text-ivory backdrop-blur">
                <span class="h-1.5 w-1.5 rounded-full bg-bronze"></span>
                Unggulan
            </span>
        @endif
    </a>

    <div class="flex flex-1 flex-col p-6">
        <div class="flex items-center justify-between gap-2">
            <span class="text-[11px] font-semibold uppercase tracking-[0.16em] text-bronze">
                {{ $portfolio->category?->name ?? 'Jahit Custom' }}
            </span>
        </div>

        <h3 class="mt-2 font-serif text-2xl font-semibold leading-snug text-charcoal transition group-hover:text-bronze">
            <a href="{{ route('gallery.show', $portfolio) }}">
                {{ $portfolio->title }}
            </a>
        </h3>

        <p class="mt-2 inline-flex items-center gap-1.5 text-xs font-medium text-taupe">
            <svg class="h-3.5 w-3.5 shrink-0 text-bronze" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/>
            </svg>
            <span>{{ $portfolio->fabric_type }}</span>
        </p>

        <p class="mt-3 line-clamp-2 flex-1 text-sm leading-relaxed text-taupe">
            {{ $portfolio->description }}
        </p>

        <div class="mt-5 flex items-center justify-between border-t border-sand/60 pt-4">
            <a href="{{ route('gallery.show', $portfolio) }}"
               class="inline-flex items-center gap-2 text-xs font-semibold uppercase tracking-[0.14em] text-charcoal transition hover:text-bronze">
                Lihat Detail &amp; Pesan
                <svg class="h-4 w-4 transition-transform group-hover:translate-x-1" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3"/>
                </svg>
            </a>
        </div>
    </div>
</article>
