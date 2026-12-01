<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Portfolio;
use Illuminate\Database\Seeder;

class CategoryPortfolioSeeder extends Seeder
{
    /**
     * Seed initial categories and bespoke portfolio items.
     */
    public function run(): void
    {
        $categoriesData = [
            ['name' => 'Kebaya & Busana Adat', 'slug' => 'kebaya-busana-adat'],
            ['name' => 'Jas & Setelan Formal', 'slug' => 'jas-setelan-formal'],
            ['name' => 'Gaun Pesta & Bridal', 'slug' => 'gaun-pesta-bridal'],
            ['name' => 'Kemeja & Batik Eksklusif', 'slug' => 'kemeja-batik-eksklusif'],
            ['name' => 'Blazer & Busana Kerja', 'slug' => 'blazer-busana-kerja'],
        ];

        $categories = [];
        foreach ($categoriesData as $item) {
            $categories[$item['slug']] = Category::query()->updateOrCreate(
                ['slug' => $item['slug']],
                ['name' => $item['name']]
            );
        }

        $portfoliosData = [
            [
                'category_slug' => 'kebaya-busana-adat',
                'title' => 'Kebaya Kartini Payet Mutiara',
                'fabric_type' => 'Brokat Prancis & Furing Sutra Habotai',
                'description' => "Kebaya Kartini berpotongan ramping dengan detail kerah klasik dan aplikasi payet mutiara jahit tangan di sepanjang garis leher serta manset. Dijahit menggunakan furing sutra habotai yang sejuk di kulit, memastikan kenyamanan penuh sepanjang acara akad maupun resepsi.\n\nSetiap pola dibuat berdasarkan 18 titik pengukuran tubuh dan melalui dua kali sesi fitting untuk siluet yang presisi tanpa terasa kaku.",
                'image' => 'portfolios/kebaya-kartini.svg',
                'is_featured' => true,
            ],
            [
                'category_slug' => 'jas-setelan-formal',
                'title' => 'Jas Bespoke Double-Breasted Charcoal',
                'fabric_type' => 'Wool Merino Super 130s Italia',
                'description' => "Setelan jas bespoke berkonstruksi half-canvas yang mengikuti kontur bahu secara alami. Dirancang dengan peak lapel tegas, kancing tanduk asli, serta saku dalam tersembunyi yang fungsional.\n\nKain Wool Merino Super 130s memberikan drape jatuh yang rapi, breathable untuk iklim tropis, dan tetap bebas kusut sepanjang jamuan formal.",
                'image' => 'portfolios/jas-bespoke.svg',
                'is_featured' => true,
            ],
            [
                'category_slug' => 'gaun-pesta-bridal',
                'title' => 'Gaun Malam Draperi Champagne',
                'fabric_type' => 'Silk Charmeuse & Tulle Halus',
                'description' => "Gaun malam panjang bersiluet A-line dengan teknik draperi asimetris di bagian pinggang untuk menonjolkan proporsi tubuh secara anggun. Dilengkapi korset internal ringan sehingga menopang postur dengan nyaman.\n\nKombinasi kilau lembut silk charmeuse dan lapisan tulle tipis menciptakan gerakan ringan saat melangkah.",
                'image' => 'portfolios/gaun-champagne.svg',
                'is_featured' => true,
            ],
            [
                'category_slug' => 'kemeja-batik-eksklusif',
                'title' => 'Kemeja Batik Tulis Sogan Modern',
                'fabric_type' => 'Katun Primisima Sutra & Furing Katun',
                'description' => "Kemeja lengan panjang berpotongan tailored fit dengan teknik sambung motif (sanggit) presisi di bagian kancing depan, saku bobok, dan lengan. Lapisan furing katun tipis menjaga struktur kemeja tetap rapi sekaligus menyerap keringat.\n\nCocok untuk acara kenegaraan, pertemuan bisnis eksklusif, maupun perayaan keluarga.",
                'image' => 'portfolios/batik-sogan.svg',
                'is_featured' => true,
            ],
            [
                'category_slug' => 'blazer-busana-kerja',
                'title' => 'Blazer Tailored Linen Sand',
                'fabric_type' => 'Linen Belgia Campuran Viscose',
                'description' => 'Blazer wanita berpotongan semi-relaxed dengan bahu terstruktur dan satu kancing depan bergaya minimalis. Menggunakan linen Belgia berkualitas tinggi yang lembut dan tidak mudah kaku, ideal untuk tampilan eksekutif modern maupun smart-casual.',
                'image' => 'portfolios/blazer-linen.svg',
                'is_featured' => false,
            ],
            [
                'category_slug' => 'kebaya-busana-adat',
                'title' => 'Beskap Jawa Bordir Benang Emas',
                'fabric_type' => 'Beludru Halus & Satin Bridal',
                'description' => 'Beskap pengantin pria dengan bordir sulur klasik benang emas di area kerah tegak dan manset. Pola bahu disesuaikan agar tampak gagah namun tetap leluasa bergerak selama prosesi adat.',
                'image' => 'portfolios/beskap-emas.svg',
                'is_featured' => false,
            ],
        ];

        foreach ($portfoliosData as $item) {
            $category = $categories[$item['category_slug']];

            Portfolio::query()->updateOrCreate(
                ['title' => $item['title']],
                [
                    'category_id' => $category->id,
                    'fabric_type' => $item['fabric_type'],
                    'description' => $item['description'],
                    'image' => $item['image'],
                    'is_featured' => $item['is_featured'],
                ]
            );
        }
    }
}
