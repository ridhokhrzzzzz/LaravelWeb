@php
    $currentLogoUrl = \App\Models\Setting::logoUrl();
    $hasCustomLogo = \App\Models\Setting::hasCustomLogo();
@endphp

<div id="logo-manager-modal"
     class="fixed inset-0 z-50 hidden items-center justify-center bg-charcoal/50 p-4 backdrop-blur-sm"
     role="dialog"
     aria-modal="true"
     aria-labelledby="logo-modal-title">
    <div class="w-full max-w-md overflow-hidden rounded-3xl border border-sand bg-ivory shadow-2xl">
        <div class="flex items-center justify-between border-b border-sand bg-linen/70 px-6 py-4">
            <div>
                <h2 id="logo-modal-title" class="font-serif text-2xl font-semibold text-charcoal">
                    Kelola Logo {{ config('atelier.brand_name') }}
                </h2>
                <p class="text-xs text-taupe">Ganti atau kembalikan logo ke tampilan default.</p>
            </div>
            <button type="button"
                    onclick="window.closeLogoModal()"
                    aria-label="Tutup modal"
                    class="flex h-8 w-8 items-center justify-center rounded-full border border-sand bg-white text-taupe transition hover:border-bronze hover:text-charcoal">
                &times;
            </button>
        </div>

        <div class="p-6">
            @if ($errors->has('logo'))
                <div class="mb-4 rounded-xl border border-red-200 bg-red-50 px-4 py-2.5 text-xs text-red-800">
                    {{ $errors->first('logo') }}
                </div>
            @endif

            <div class="flex flex-col items-center rounded-2xl border border-sand bg-white p-5">
                <span class="text-[10px] font-semibold uppercase tracking-[0.16em] text-taupe">
                    Pratinjau Logo Saat Ini
                </span>
                <img
                    id="logo-modal-preview"
                    src="{{ $currentLogoUrl }}"
                    alt="Pratinjau Logo {{ config('atelier.brand_name') }}"
                    class="mt-3 h-24 w-24 rounded-full border border-bronze/40 bg-linen object-cover shadow-sm"
                >
            </div>

            <form action="{{ route('admin.logo.update') }}" method="POST" enctype="multipart/form-data" class="mt-5 space-y-4">
                @csrf

                <div>
                    <label for="logo-file-input"
                           class="inline-flex w-full cursor-pointer items-center justify-center gap-2 rounded-xl border border-dashed border-bronze/60 bg-linen/70 px-4 py-3 text-xs font-semibold uppercase tracking-[0.12em] text-bronze transition hover:border-bronze hover:bg-linen">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5m-13.5-9L12 3m0 0 4.5 4.5M12 3v13.5"/>
                        </svg>
                        Pilih dari Galeri
                    </label>
                    <input
                        id="logo-file-input"
                        type="file"
                        name="logo"
                        accept="image/*"
                        required
                        class="sr-only"
                    >
                    <p id="logo-file-name" class="mt-2 text-center text-[11px] text-taupe">
                        Format PNG, JPG, JPEG, WEBP, atau SVG (maks. 2 MB).
                    </p>
                </div>

                <div class="flex items-center gap-3">
                    <button type="submit"
                            class="flex-1 rounded-full bg-bronze px-5 py-3 text-xs font-semibold uppercase tracking-[0.14em] text-white shadow-sm transition hover:bg-bronze-dark">
                        Simpan Logo
                    </button>
                </div>
            </form>

            @if ($hasCustomLogo)
                <form action="{{ route('admin.logo.destroy') }}" method="POST"
                      onsubmit="return confirm('Hapus logo kustom dan kembalikan ke logo default?');"
                      class="mt-3">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                            class="w-full rounded-full border border-red-200 bg-red-50 px-5 py-2.5 text-xs font-semibold uppercase tracking-[0.12em] text-red-700 transition hover:bg-red-100">
                        Hapus Logo
                    </button>
                </form>
            @endif
        </div>
    </div>
</div>

<script>
    (function () {
        const modal = document.getElementById('logo-manager-modal');
        const fileInput = document.getElementById('logo-file-input');
        const previewImg = document.getElementById('logo-modal-preview');
        const fileNameEl = document.getElementById('logo-file-name');

        window.openLogoModal = function () {
            if (!modal) {
                return;
            }
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        };

        window.closeLogoModal = function () {
            if (!modal) {
                return;
            }
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        };

        modal?.addEventListener('click', function (event) {
            if (event.target === modal) {
                window.closeLogoModal();
            }
        });

        fileInput?.addEventListener('change', function (event) {
            const file = event.target.files?.[0];
            if (!file) {
                return;
            }
            if (fileNameEl) {
                fileNameEl.textContent = file.name;
            }
            const reader = new FileReader();
            reader.onload = function (e) {
                if (previewImg && e.target?.result) {
                    previewImg.src = e.target.result;
                }
            };
            reader.readAsDataURL(file);
        });

        @if ($errors->has('logo'))
            window.openLogoModal();
        @endif
    })();
</script>
