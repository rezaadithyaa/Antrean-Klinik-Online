<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\ArticleCategory;
use App\Models\User;
use Illuminate\Database\Seeder;

class ArticleSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('email', 'admin@klinik.test')->first();
        if (! $admin) {
            return;
        }

        $categories = [
            ['name' => 'Kesehatan Umum', 'slug' => 'kesehatan-umum'],
            ['name' => 'Kesehatan Gigi', 'slug' => 'kesehatan-gigi'],
            ['name' => 'Ibu & Anak', 'slug' => 'ibu-dan-anak'],
        ];

        foreach ($categories as $cat) {
            ArticleCategory::firstOrCreate(['slug' => $cat['slug']], ['name' => $cat['name']]);
        }

        $umum = ArticleCategory::where('slug', 'kesehatan-umum')->first();
        $gigi = ArticleCategory::where('slug', 'kesehatan-gigi')->first();
        $kia = ArticleCategory::where('slug', 'ibu-dan-anak')->first();

        $articles = [
            [
                'category_id' => $umum->id,
                'title' => 'Cara Menjaga Daya Tahan Tubuh di Musim Hujan',
                'slug' => 'cara-menjaga-daya-tahan-tubuh-di-musim-hujan',
                'body' => 'Konsumsi makanan bergizi seimbang, cukupi kebutuhan cairan harian, tidur minimal 7 jam, dan rutin mencuci tangan sebelum makan untuk mencegah infeksi saluran pernapasan.',
            ],
            [
                'category_id' => $gigi->id,
                'title' => 'Pentingnya Kontrol Gigi Setiap 6 Bulan Sekali',
                'slug' => 'pentingnya-kontrol-gigi-setiap-6-bulan-sekali',
                'body' => 'Pemeriksaan gigi berkala membantu mendeteksi karang gigi dan gigi berlubang sejak dini sebelum menimbulkan nyeri atau infeksi lebih lanjut.',
            ],
            [
                'category_id' => $kia->id,
                'title' => 'Panduan Pertolongan Pertama Saat Anak Demam',
                'slug' => 'panduan-pertolongan-pertama-saat-anak-demam',
                'body' => 'Pantau suhu tubuh anak secara berkala, berikan kompres hangat, pastikan asupan cairan cukup, dan segera periksakan ke dokter apabila demam tinggi disertai kejang atau anak tampak lemas.',
            ],
        ];

        foreach ($articles as $art) {
            Article::firstOrCreate(
                ['slug' => $art['slug']],
                [
                    'category_id' => $art['category_id'],
                    'author_id' => $admin->id,
                    'title' => $art['title'],
                    'body' => $art['body'],
                    'published_at' => now(),
                ]
            );
        }
    }
}
