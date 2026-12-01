<?php

$rawWhatsapp = preg_replace('/\D+/', '', (string) env('ATELIER_WHATSAPP_NUMBER', ''));
$whatsappNumber = ($rawWhatsapp !== null && $rawWhatsapp !== '') ? $rawWhatsapp : '6288286492777';

return [
    'brand_name' => env('ATELIER_BRAND_NAME', 'Atelier Senja'),
    'tagline' => 'Bespoke & Custom Tailoring',
    'whatsapp_number' => $whatsappNumber,
    'whatsapp_display' => env('ATELIER_WHATSAPP_DISPLAY') ?: '+'.preg_replace('/^(\d{2})(\d{3})(\d{4})(\d+)$/', '$1 $2-$3-$4', $whatsappNumber),
    'address' => 'Jl. Kemang Raya No. 48, Jakarta Selatan',
    'hours' => 'Selasa – Minggu, 10.00 – 19.00 WIB',
    'email' => 'atelier@ateliersenja.id',
    'instagram' => '@ateliersenja.tailor',
];
