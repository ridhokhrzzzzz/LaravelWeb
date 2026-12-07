@extends('layouts.admin')

@section('title', 'Riwayat Aktivitas — Admin ' . config('atelier.brand_name'))

@section('content')
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div>
            <h1 class="font-serif text-3xl font-semibold text-charcoal sm:text-4xl">Riwayat Aktivitas Perubahan</h1>
            <p class="mt-1 text-sm text-taupe">Catatan otomatis setiap penambahan, pembaruan, dan penghapusan data portofolio maupun kategori.</p>
        </div>

        <a href="{{ route('admin.portfolios.index') }}"
           class="inline-flex items-center justify-center rounded-full border border-sand bg-white px-5 py-2.5 text-xs font-semibold uppercase tracking-[0.14em] text-charcoal transition hover:border-bronze hover:text-bronze">
            &larr; Kembali ke Portofolio
        </a>
    </div>

    {{-- Filter Tipe Log --}}
    <div class="mt-6 flex flex-wrap items-center gap-2">
        <a href="{{ route('admin.activity-logs.index') }}"
           class="rounded-full border px-4 py-1.5 text-xs font-semibold transition {{ $activeType === '' ? 'border-charcoal bg-charcoal text-ivory' : 'border-sand bg-white text-charcoal hover:border-bronze' }}">
            Semua Aktivitas
        </a>
        <a href="{{ route('admin.activity-logs.index', ['tipe' => 'portfolio']) }}"
           class="rounded-full border px-4 py-1.5 text-xs font-semibold transition {{ $activeType === 'portfolio' ? 'border-charcoal bg-charcoal text-ivory' : 'border-sand bg-white text-charcoal hover:border-bronze' }}">
            Portofolio
        </a>
        <a href="{{ route('admin.activity-logs.index', ['tipe' => 'category']) }}"
           class="rounded-full border px-4 py-1.5 text-xs font-semibold transition {{ $activeType === 'category' ? 'border-charcoal bg-charcoal text-ivory' : 'border-sand bg-white text-charcoal hover:border-bronze' }}">
            Kategori
        </a>
        <a href="{{ route('admin.activity-logs.index', ['tipe' => 'testimonial']) }}"
           class="rounded-full border px-4 py-1.5 text-xs font-semibold transition {{ $activeType === 'testimonial' ? 'border-charcoal bg-charcoal text-ivory' : 'border-sand bg-white text-charcoal hover:border-bronze' }}">
            Testimoni
        </a>
        <a href="{{ route('admin.activity-logs.index', ['tipe' => 'setting']) }}"
           class="rounded-full border px-4 py-1.5 text-xs font-semibold transition {{ $activeType === 'setting' ? 'border-charcoal bg-charcoal text-ivory' : 'border-sand bg-white text-charcoal hover:border-bronze' }}">
            Pengaturan Alya
        </a>
        <a href="{{ route('admin.activity-logs.index', ['tipe' => 'user']) }}"
           class="rounded-full border px-4 py-1.5 text-xs font-semibold transition {{ $activeType === 'user' ? 'border-charcoal bg-charcoal text-ivory' : 'border-sand bg-white text-charcoal hover:border-bronze' }}">
            Pengguna
        </a>
    </div>

    <div class="mt-6 overflow-hidden rounded-3xl border border-sand bg-white shadow-sm">
        @if ($logs->isNotEmpty())
            <div class="divide-y divide-sand/70">
                @foreach ($logs as $log)
                    @php
                        $eventBadge = match ($log->event) {
                            'created' => 'bg-emerald-50 text-emerald-800 border-emerald-200',
                            'updated' => 'bg-amber-50 text-amber-800 border-amber-200',
                            'deleted' => 'bg-red-50 text-red-800 border-red-200',
                            default => 'bg-linen text-charcoal border-sand',
                        };
                        $attributes = $log->properties->get('attributes', []);
                        $oldValues = $log->properties->get('old', []);
                        $subjectTitle = $log->subject?->title ?? $log->subject?->name ?? ($attributes['title'] ?? $attributes['name'] ?? '#'.$log->subject_id);
                    @endphp

                    <div class="p-5 sm:p-6">
                        <div class="flex flex-col justify-between gap-2 sm:flex-row sm:items-center">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="rounded-full border px-2.5 py-0.5 text-[10px] font-semibold uppercase tracking-[0.12em] {{ $eventBadge }}">
                                    {{ $log->event ?? $log->description }}
                                </span>
                                <span class="rounded-full bg-linen px-2.5 py-0.5 text-[10px] font-semibold uppercase tracking-[0.12em] text-bronze">
                                    {{ $log->log_name }}
                                </span>
                                <span class="font-serif text-lg font-semibold text-charcoal">
                                    {{ $subjectTitle }}
                                </span>
                            </div>

                            <div class="text-xs text-taupe">
                                Oleh <strong class="font-semibold text-charcoal">{{ $log->causer?->name ?? 'Sistem' }}</strong>
                                &middot; {{ $log->created_at?->timezone('Asia/Jakarta')->translatedFormat('d M Y, H:i') }} WIB
                            </div>
                        </div>

                        @if (is_array($attributes) && count($attributes) > 0)
                            <div class="mt-3 rounded-2xl border border-sand/70 bg-ivory/60 p-3.5 text-xs">
                                <ul class="space-y-1.5 text-charcoal/85">
                                    @foreach ($attributes as $field => $newValue)
                                        @php
                                            $oldValue = $oldValues[$field] ?? null;
                                        @endphp
                                        <li>
                                            <span class="font-semibold text-taupe">{{ $field }}:</span>
                                            @if ($log->event === 'updated' && array_key_exists($field, $oldValues))
                                                <span class="line-through text-red-700/80">{{ is_bool($oldValue) ? ($oldValue ? 'true' : 'false') : \Illuminate\Support\Str::limit((string) $oldValue, 60) }}</span>
                                                &rarr;
                                            @endif
                                            <span class="font-medium text-charcoal">{{ is_bool($newValue) ? ($newValue ? 'true' : 'false') : \Illuminate\Support\Str::limit((string) $newValue, 80) }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>

            @if ($logs->hasPages())
                <div class="border-t border-sand p-5">
                    {{ $logs->links() }}
                </div>
            @endif
        @else
            <div class="p-12 text-center text-sm text-taupe">
                Belum ada riwayat aktivitas perubahan data yang tercatat.
            </div>
        @endif
    </div>
@endsection
