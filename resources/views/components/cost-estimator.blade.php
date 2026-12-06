@php
    $estimator = config('atelier.estimator');
    $garmentTypes = $estimator['garment_types'] ?? [];
    $complexityLevels = $estimator['complexity_levels'] ?? [];
    $fabricSources = $estimator['fabric_sources'] ?? [];

    $defaultGarment = $garmentTypes[0] ?? ['label' => 'Kebaya & Busana Adat', 'min' => 450000, 'max' => 850000];
    $defaultComplexity = $complexityLevels[0] ?? ['label' => 'Standar (Potongan Klasik)', 'multiplier' => 1.0];
    $defaultFabric = $fabricSources[0] ?? ['label' => 'Bawa Kain Sendiri', 'min_add' => 0, 'max_add' => 0];

    $initialMin = (int) round(($defaultGarment['min'] * $defaultComplexity['multiplier']) + $defaultFabric['min_add']);
    $initialMax = (int) round(($defaultGarment['max'] * $defaultComplexity['multiplier']) + $defaultFabric['max_add']);
    $initialRange = 'Rp '.number_format($initialMin, 0, ',', '.').' – Rp '.number_format($initialMax, 0, ',', '.');

    $waNumber = \App\Models\Portfolio::resolvedWhatsappNumber();
    $brandName = config('atelier.brand_name');
    $initialMessage = implode("\n", [
        "Halo {$brandName}, saya baru mencoba simulasi estimasi biaya jahit dengan rincian berikut:",
        '',
        "*Jenis Pakaian:* {$defaultGarment['label']}",
        "*Tingkat Kerumitan:* {$defaultComplexity['label']}",
        "*Sumber Bahan Kain:* {$defaultFabric['label']}",
        "*Kisaran Estimasi:* {$initialRange}",
        '',
        'Mohon informasi lebih lanjut dan jadwal konsultasi pengukuran. Terima kasih.',
    ]);
    $initialWaUrl = \App\Models\Portfolio::whatsappLink($initialMessage);
@endphp

<section id="simulasi-biaya" class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
    <div class="overflow-hidden rounded-3xl border border-sand bg-white shadow-sm">
        <div class="grid lg:grid-cols-12">
            {{-- Form Controls --}}
            <div class="p-6 sm:p-10 lg:col-span-7">
                <p class="text-xs font-semibold uppercase tracking-[0.2em] text-bronze">Kalkulator Transparan</p>
                <h2 class="mt-2 font-serif text-3xl font-semibold text-charcoal sm:text-4xl">
                    Simulasi Estimasi Biaya Jahit
                </h2>
                <p class="mt-2 text-sm leading-relaxed text-taupe">
                    Pilih jenis pakaian, tingkat kerumitan model, dan sumber kain untuk melihat kisaran biaya jahit custom secara langsung.
                </p>

                <div class="mt-8 space-y-6">
                    <div>
                        <label for="sim-garment" class="block text-xs font-semibold uppercase tracking-[0.14em] text-taupe">
                            1. Jenis Pakaian
                        </label>
                        <select id="sim-garment"
                                class="mt-2 w-full rounded-xl border border-sand bg-ivory/60 px-4 py-3 text-sm font-medium text-charcoal focus:border-bronze focus:bg-white focus:outline-none">
                            @foreach ($garmentTypes as $item)
                                <option value="{{ $item['key'] }}"
                                        data-label="{{ $item['label'] }}"
                                        data-min="{{ $item['min'] }}"
                                        data-max="{{ $item['max'] }}">
                                    {{ $item['label'] }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="sim-complexity" class="block text-xs font-semibold uppercase tracking-[0.14em] text-taupe">
                            2. Tingkat Kerumitan Model
                        </label>
                        <select id="sim-complexity"
                                class="mt-2 w-full rounded-xl border border-sand bg-ivory/60 px-4 py-3 text-sm font-medium text-charcoal focus:border-bronze focus:bg-white focus:outline-none">
                            @foreach ($complexityLevels as $item)
                                <option value="{{ $item['key'] }}"
                                        data-label="{{ $item['label'] }}"
                                        data-multiplier="{{ $item['multiplier'] }}">
                                    {{ $item['label'] }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <span class="block text-xs font-semibold uppercase tracking-[0.14em] text-taupe">
                            3. Sumber Bahan Kain
                        </span>
                        <div class="mt-2 grid gap-3 sm:grid-cols-2">
                            @foreach ($fabricSources as $index => $item)
                                <label class="flex cursor-pointer items-center gap-3 rounded-xl border border-sand bg-ivory/60 px-4 py-3 text-sm transition hover:border-bronze">
                                    <input
                                        type="radio"
                                        name="sim_fabric"
                                        value="{{ $item['key'] }}"
                                        data-label="{{ $item['label'] }}"
                                        data-min-add="{{ $item['min_add'] }}"
                                        data-max-add="{{ $item['max_add'] }}"
                                        @checked($index === 0)
                                        class="h-4 w-4 border-sand text-bronze focus:ring-bronze"
                                    >
                                    <span class="font-medium text-charcoal">{{ $item['label'] }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            {{-- Live Result Panel --}}
            <div class="flex flex-col justify-between border-t border-sand bg-linen/60 p-6 sm:p-10 lg:col-span-5 lg:border-l lg:border-t-0">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-[0.18em] text-bronze">Perkiraan Biaya</p>
                    <p id="sim-price-range" class="mt-3 font-serif text-3xl font-semibold text-charcoal sm:text-4xl">
                        {{ $initialRange }}
                    </p>
                    <p class="mt-2 text-xs leading-relaxed text-taupe">
                        *Estimasi bersifat indikatif dan dapat disesuaikan setelah konsultasi desain, ukuran, serta pilihan material akhir.
                    </p>

                    <dl class="mt-6 space-y-3 border-t border-sand pt-5 text-xs">
                        <div class="flex items-center justify-between gap-2">
                            <dt class="text-taupe">Model Pakaian</dt>
                            <dd id="sim-summary-garment" class="font-semibold text-charcoal text-right">{{ $defaultGarment['label'] }}</dd>
                        </div>
                        <div class="flex items-center justify-between gap-2">
                            <dt class="text-taupe">Kerumitan</dt>
                            <dd id="sim-summary-complexity" class="font-semibold text-charcoal text-right">{{ $defaultComplexity['label'] }}</dd>
                        </div>
                        <div class="flex items-center justify-between gap-2">
                            <dt class="text-taupe">Sumber Kain</dt>
                            <dd id="sim-summary-fabric" class="font-semibold text-charcoal text-right">{{ $defaultFabric['label'] }}</dd>
                        </div>
                    </dl>
                </div>

                <div class="mt-8">
                    <a id="sim-wa-btn"
                       href="{{ $initialWaUrl }}"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="inline-flex w-full items-center justify-center gap-2.5 rounded-full bg-[#1F7A4C] px-6 py-4 text-center text-xs font-semibold uppercase tracking-[0.14em] text-white shadow-md transition hover:bg-[#17603B]">
                        <svg class="h-5 w-5 shrink-0" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M20.52 3.48A11.86 11.86 0 0 0 12.06 0C5.5 0 .16 5.34.16 11.9c0 2.1.55 4.15 1.59 5.95L0 24l6.33-1.66a11.87 11.87 0 0 0 5.73 1.46h.01c6.56 0 11.9-5.34 11.9-11.9 0-3.18-1.24-6.17-3.45-8.42Zm-8.46 18.3a9.87 9.87 0 0 1-5.03-1.38l-.36-.21-3.76.98 1-3.66-.24-.38a9.86 9.86 0 0 1-1.51-5.23c0-5.45 4.44-9.89 9.9-9.89 2.64 0 5.12 1.03 6.99 2.9a9.83 9.83 0 0 1 2.9 6.99c0 5.46-4.44 9.9-9.89 9.9Zm5.42-7.4c-.3-.15-1.76-.87-2.03-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.94 1.17-.17.2-.35.22-.65.07-.3-.15-1.26-.46-2.4-1.48-.89-.79-1.49-1.76-1.66-2.06-.17-.3-.02-.46.13-.61.13-.13.3-.35.45-.52.15-.17.2-.3.3-.5.1-.2.05-.37-.02-.52-.08-.15-.67-1.61-.92-2.21-.24-.58-.49-.5-.67-.51h-.57c-.2 0-.52.07-.79.37-.27.3-1.04 1.02-1.04 2.48s1.07 2.88 1.22 3.08c.15.2 2.1 3.21 5.08 4.5.71.31 1.26.49 1.69.63.71.23 1.36.2 1.87.12.57-.09 1.76-.72 2.01-1.41.25-.7.25-1.29.17-1.41-.07-.12-.27-.2-.57-.35Z"/>
                        </svg>
                        Konsultasi Hasil Simulasi via WhatsApp
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
    (function () {
        const garmentSelect = document.getElementById('sim-garment');
        const complexitySelect = document.getElementById('sim-complexity');
        const fabricRadios = document.querySelectorAll('input[name="sim_fabric"]');
        const priceRangeEl = document.getElementById('sim-price-range');
        const summaryGarmentEl = document.getElementById('sim-summary-garment');
        const summaryComplexityEl = document.getElementById('sim-summary-complexity');
        const summaryFabricEl = document.getElementById('sim-summary-fabric');
        const waBtn = document.getElementById('sim-wa-btn');

        if (!garmentSelect || !complexitySelect || !waBtn) {
            return;
        }

        const waNumber = @json($waNumber);
        const brandName = @json($brandName);

        const formatIdr = (amount) => 'Rp ' + Number(amount).toLocaleString('id-ID');

        const updateEstimator = () => {
            const garmentOpt = garmentSelect.options[garmentSelect.selectedIndex];
            const complexityOpt = complexitySelect.options[complexitySelect.selectedIndex];
            const fabricRadio = document.querySelector('input[name="sim_fabric"]:checked');

            if (!garmentOpt || !complexityOpt || !fabricRadio) {
                return;
            }

            const minBase = Number(garmentOpt.dataset.min || 0);
            const maxBase = Number(garmentOpt.dataset.max || 0);
            const multiplier = Number(complexityOpt.dataset.multiplier || 1);
            const minAdd = Number(fabricRadio.dataset.minAdd || 0);
            const maxAdd = Number(fabricRadio.dataset.maxAdd || 0);

            const totalMin = Math.round((minBase * multiplier) + minAdd);
            const totalMax = Math.round((maxBase * multiplier) + maxAdd);
            const rangeText = formatIdr(totalMin) + ' – ' + formatIdr(totalMax);

            const garmentLabel = garmentOpt.dataset.label || '';
            const complexityLabel = complexityOpt.dataset.label || '';
            const fabricLabel = fabricRadio.dataset.label || '';

            priceRangeEl.textContent = rangeText;
            summaryGarmentEl.textContent = garmentLabel;
            summaryComplexityEl.textContent = complexityLabel;
            summaryFabricEl.textContent = fabricLabel;

            const message = [
                `Halo ${brandName}, saya baru mencoba simulasi estimasi biaya jahit dengan rincian berikut:`,
                '',
                `*Jenis Pakaian:* ${garmentLabel}`,
                `*Tingkat Kerumitan:* ${complexityLabel}`,
                `*Sumber Bahan Kain:* ${fabricLabel}`,
                `*Kisaran Estimasi:* ${rangeText}`,
                '',
                'Mohon informasi lebih lanjut dan jadwal konsultasi pengukuran. Terima kasih.'
            ].join('\n');

            waBtn.href = `https://wa.me/${waNumber}?text=${encodeURIComponent(message)}`;
        };

        garmentSelect.addEventListener('change', updateEstimator);
        complexitySelect.addEventListener('change', updateEstimator);
        fabricRadios.forEach((radio) => radio.addEventListener('change', updateEstimator));
    })();
</script>
