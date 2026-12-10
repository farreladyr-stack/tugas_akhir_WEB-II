<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Kuliner & Oleh-Oleh',
                'slug' => 'kuliner-oleh-oleh',
                'description' => 'Aneka camilan khas daerah, makanan ringan renyah, dan oleh-oleh autentik buatan UMKM lokal.',
                'icon' => 'bi-basket2-fill',
            ],
            [
                'name' => 'Kopi & Minuman',
                'slug' => 'kopi-minuman',
                'description' => 'Biji kopi pilihan, bubuk kopi sangrai, serta minuman herbal siap seduh dari petani Nusantara.',
                'icon' => 'bi-cup-hot-fill',
            ],
            [
                'name' => 'Fashion & Wastra',
                'slug' => 'fashion-wastra',
                'description' => 'Kain tapis, batik tulis, busana etnik modern, dan perlengkapan sandang karya pengrajin lokal.',
                'icon' => 'bi-bag-heart-fill',
            ],
            [
                'name' => 'Kerajinan Tangan',
                'slug' => 'kerajinan-tangan',
                'description' => 'Produk anyaman, dekorasi rumah estetik, dan kriya bernilai seni tinggi dari bahan alami.',
                'icon' => 'bi-palette-fill',
            ],
            [
                'name' => 'Herbal & Kesehatan',
                'slug' => 'herbal-kesehatan',
                'description' => 'Madu murni, jamu tradisional modern, dan produk perawatan tubuh alami tanpa bahan kimia berbahaya.',
                'icon' => 'bi-heart-pulse-fill',
            ],
            [
                'name' => 'Aksesoris & Rumah Tangga',
                'slug' => 'aksesoris-rumah-tangga',
                'description' => 'Lampu hias, wadah serbaguna, dan aksesoris fungsional untuk mempercantik hunian Anda.',
                'icon' => 'bi-house-heart-fill',
            ],
        ];

        foreach ($categories as $category) {
            Category::updateOrCreate(
                ['slug' => $category['slug']],
                $category
            );
        }
    }
}
