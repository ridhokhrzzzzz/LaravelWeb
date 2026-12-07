<?php

$rawWhatsapp = preg_replace('/\D+/', '', (string) env('ATELIER_WHATSAPP_NUMBER', ''));
$whatsappNumber = ($rawWhatsapp !== null && $rawWhatsapp !== '') ? $rawWhatsapp : '6288286492777';

return [
    'brand_name' => env('ATELIER_BRAND_NAME', 'Alya'),
    'tagline' => 'A – Akurat, L – Lengkap, Y – Yakin, A – Artistik',
    'whatsapp_number' => $whatsappNumber,
    'whatsapp_display' => env('ATELIER_WHATSAPP_DISPLAY') ?: '+'.preg_replace('/^(\d{2})(\d{3})(\d{4})(\d+)$/', '$1 $2-$3-$4', $whatsappNumber),
    'address' => 'Jl. Kemang Raya No. 48, Jakarta Selatan',
    'hours' => 'Selasa – Minggu, 10.00 – 19.00 WIB',
    'email' => 'atelier@ateliersenja.id',
    'instagram' => '@ateliersenja.tailor',
    'estimator' => [
        'garment_types' => [
            ['key' => 'kebaya', 'label' => 'Kebaya & Busana Adat', 'min' => 450000, 'max' => 850000],
            ['key' => 'jas', 'label' => 'Jas & Setelan Formal', 'min' => 1200000, 'max' => 2200000],
            ['key' => 'kemeja-batik', 'label' => 'Kemeja & Batik Eksklusif', 'min' => 250000, 'max' => 450000],
            ['key' => 'gaun', 'label' => 'Gaun Pesta & Bridal', 'min' => 950000, 'max' => 1800000],
            ['key' => 'blazer', 'label' => 'Blazer & Busana Kerja', 'min' => 550000, 'max' => 950000],
        ],
        'complexity_levels' => [
            ['key' => 'standar', 'label' => 'Standar (Potongan Klasik)', 'multiplier' => 1.0],
            ['key' => 'menengah', 'label' => 'Menengah (Furing & Detail Khusus)', 'multiplier' => 1.25],
            ['key' => 'eksklusif', 'label' => 'Eksklusif (Payet / Bordir / Draperi)', 'multiplier' => 1.55],
        ],
        'fabric_sources' => [
            ['key' => 'bawa-sendiri', 'label' => 'Bawa Kain Sendiri', 'min_add' => 0, 'max_add' => 0],
            ['key' => 'dari-penjahit', 'label' => 'Kain dari Atelier / Penjahit', 'min_add' => 350000, 'max_add' => 950000],
        ],
    ],
];
