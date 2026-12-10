<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Storage::disk('public')->makeDirectory('products');

        $products = [
            [
                'category_slug' => 'kuliner-oleh-oleh',
                'name' => 'Keripik Pisang Cokelat Lumer Lampung',
                'slug' => 'keripik-pisang-cokelat-lumer-lampung',
                'description' => "Keripik pisang kepok pilihan khas Bandar Lampung yang digoreng renyah lalu dibalut lelehan cokelat premium tebal.\n\nCocok sebagai camilan keluarga maupun oleh-oleh khas Lampung. Tanpa bahan pengawet, dikemas higienis dalam kemasan standing pouch zip-lock 250 gram.",
                'price' => 28000,
                'stock' => 45,
                'is_featured' => true,
                'palette' => [[108, 74, 182], [255, 159, 67]],
                'badge' => 'KULINER',
            ],
            [
                'category_slug' => 'kopi-minuman',
                'name' => 'Kopi Robusta Lampung Premium 250g',
                'slug' => 'kopi-robusta-lampung-premium-250g',
                'description' => "Kopi bubuk Robusta petik merah dari dataran tinggi Lampung Barat dengan profil rasa bold, aroma cokelat panggang, dan aftertaste manis alami.\n\nDisangrai fresh setiap minggu oleh roastery UMKM lokal. Tersedia dalam gilingan halus untuk tubruk maupun medium untuk V60/French Press.",
                'price' => 48000,
                'stock' => 30,
                'is_featured' => true,
                'palette' => [[79, 50, 150], [217, 119, 6]],
                'badge' => 'KOPI',
            ],
            [
                'category_slug' => 'fashion-wastra',
                'name' => 'Selendang Tapis Lampung Motif Siger',
                'slug' => 'selendang-tapis-lampung-motif-siger',
                'description' => "Selendang tenun Tapis Lampung asli dengan sulaman benang emas motif Siger yang elegan dan berwibawa.\n\nDikerjakan dengan ketelitian tinggi oleh penenun UMKM perempuan di Bandar Lampung. Sangat cocok untuk acara resmi, wisuda, maupun koleksi busana etnik.",
                'price' => 275000,
                'stock' => 12,
                'is_featured' => true,
                'palette' => [[108, 74, 182], [245, 158, 11]],
                'badge' => 'WASTRA',
            ],
            [
                'category_slug' => 'kerajinan-tangan',
                'name' => 'Tas Anyaman Pandan Etnik Minimalis',
                'slug' => 'tas-anyaman-pandan-etnik-minimalis',
                'description' => "Tas tangan ramah lingkungan berbahan daun pandan laut pilihan yang dianyam rapi dengan lapisan kain furing lembut di bagian dalam.\n\nRingan, kuat, dan bergaya modern untuk menemani aktivitas harian maupun liburan santai.",
                'price' => 135000,
                'stock' => 18,
                'is_featured' => true,
                'palette' => [[91, 61, 161], [251, 146, 60]],
                'badge' => 'KRIYA',
            ],
            [
                'category_slug' => 'herbal-kesehatan',
                'name' => 'Madu Hutan Murni Nusantara 500ml',
                'slug' => 'madu-hutan-murni-nusantara-500ml',
                'description' => "Madu hutan liar murni 100% tanpa campuran gula atau pemanis buatan, dipanen secara lestari oleh kelompok tani hutan.\n\nKaya antioksidan dan enzim alami untuk menjaga daya tahan tubuh setiap hari. Dikemas dalam botol kaca food-grade.",
                'price' => 95000,
                'stock' => 24,
                'is_featured' => false,
                'palette' => [[124, 58, 237], [255, 159, 67]],
                'badge' => 'HERBAL',
            ],
            [
                'category_slug' => 'kuliner-oleh-oleh',
                'name' => 'Sambal Teri Medan Kemasan Botol 200g',
                'slug' => 'sambal-teri-medan-kemasan-botol-200g',
                'description' => "Perpaduan teri medan renyah dengan cabai rawit merah segar, bawang goreng, dan rempah pilihan yang dimasak perlahan.\n\nPraktis dibawa bepergian, nikmat disantap bersama nasi hangat. Tahan hingga 3 bulan di suhu ruang sebelum segel dibuka.",
                'price' => 35000,
                'stock' => 40,
                'is_featured' => false,
                'palette' => [[108, 74, 182], [239, 68, 68]],
                'badge' => 'KULINER',
            ],
            [
                'category_slug' => 'aksesoris-rumah-tangga',
                'name' => 'Lampu Meja Anyaman Bambu Estetik',
                'slug' => 'lampu-meja-anyaman-bambu-estetik',
                'description' => "Lampu tidur dan lampu hias meja dari anyaman bambu alami yang menghasilkan pendar cahaya hangat dan menenangkan.\n\nSudah termasuk kabel saklar dan fitting standar E27. Ideal untuk ruang tamu, kamar tidur, maupun kafe bernuansa tropis.",
                'price' => 165000,
                'stock' => 10,
                'is_featured' => false,
                'palette' => [[55, 48, 163], [255, 159, 67]],
                'badge' => 'DEKORASI',
            ],
            [
                'category_slug' => 'fashion-wastra',
                'name' => 'Kemeja Batik Cap Modern Lengan Pendek',
                'slug' => 'kemeja-batik-cap-modern-lengan-pendek',
                'description' => "Kemeja batik cap berbahan katun primisima yang adem, menyerap keringat, dan memiliki potongan slim-regular yang rapi.\n\nMemadukan motif geometris kontemporer dengan warna elegan untuk tampilan kerja maupun kasual.",
                'price' => 185000,
                'stock' => 22,
                'is_featured' => false,
                'palette' => [[67, 56, 202], [245, 158, 11]],
                'badge' => 'FASHION',
            ],
        ];

        foreach ($products as $item) {
            $category = Category::where('slug', $item['category_slug'])->first();

            if (! $category) {
                continue;
            }

            $imageRelativePath = 'products/' . $item['slug'] . '.png';
            $fullImagePath = Storage::disk('public')->path($imageRelativePath);
            if (! file_exists($fullImagePath)) {
                $this->generateProductImage(
                    $fullImagePath,
                    $item['name'],
                    $item['badge'],
                    $item['palette'][0],
                    $item['palette'][1]
                );
            }

            Product::updateOrCreate(
                ['slug' => $item['slug']],
                [
                    'category_id' => $category->id,
                    'name' => $item['name'],
                    'description' => $item['description'],
                    'price' => $item['price'],
                    'stock' => $item['stock'],
                    'image' => $imageRelativePath,
                    'is_featured' => $item['is_featured'],
                ]
            );
        }
    }

    /**
     * Generate a clean, crisp PNG product preview image using PHP GD.
     */
    private function generateProductImage(string $fullPath, string $title, string $badge, array $primaryRgb, array $accentRgb): void
    {
        if (! function_exists('imagecreatetruecolor')) {
            return;
        }

        $width = 800;
        $height = 600;
        $img = imagecreatetruecolor($width, $height);
        imagealphablending($img, true);
        imagesavealpha($img, true);

        // Smooth diagonal gradient background
        for ($y = 0; $y < $height; $y++) {
            $ratio = $y / $height;
            $r = (int) ($primaryRgb[0] * (1 - $ratio * 0.35) + 32 * ($ratio * 0.35));
            $g = (int) ($primaryRgb[1] * (1 - $ratio * 0.35) + 36 * ($ratio * 0.35));
            $b = (int) ($primaryRgb[2] * (1 - $ratio * 0.35) + 58 * ($ratio * 0.35));
            $lineColor = imagecolorallocate($img, max(0, min(255, $r)), max(0, min(255, $g)), max(0, min(255, $b)));
            imageline($img, 0, $y, $width, $y, $lineColor);
        }

        // Decorative translucent circles
        $accentSoft = imagecolorallocatealpha($img, $accentRgb[0], $accentRgb[1], $accentRgb[2], 80);
        $whiteSoft = imagecolorallocatealpha($img, 255, 255, 255, 108);
        imagefilledellipse($img, 650, 120, 280, 280, $accentSoft);
        imagefilledellipse($img, 140, 480, 320, 320, $whiteSoft);

        // Central card frame
        $cardBg = imagecolorallocatealpha($img, 255, 255, 255, 14);
        imagefilledrectangle($img, 90, 130, 710, 470, $cardBg);

        // Accent bar
        $accentColor = imagecolorallocate($img, $accentRgb[0], $accentRgb[1], $accentRgb[2]);
        imagefilledrectangle($img, 90, 130, 710, 142, $accentColor);

        // Text colors
        $navy = imagecolorallocate($img, 32, 36, 58);
        $purple = imagecolorallocate($img, 108, 74, 182);
        $muted = imagecolorallocate($img, 100, 116, 139);
        $white = imagecolorallocate($img, 255, 255, 255);

        // Badge pill
        imagefilledrectangle($img, 130, 180, 290, 218, $accentColor);
        imagestring($img, 4, 150, 191, $badge, $white);

        // Wrap title text neatly
        $wrapped = explode("\n", wordwrap($title, 32, "\n"));
        $yText = 250;
        foreach (array_slice($wrapped, 0, 3) as $line) {
            imagestring($img, 5, 130, $yText, $line, $navy);
            $yText += 28;
        }

        // Brand signature
        imagestring($img, 4, 130, 405, '@zahranmarket  |  Produk UMKM Unggulan', $purple);
        imagestring($img, 3, 130, 430, 'Bandar Lampung - Indonesia', $muted);

        imagepng($img, $fullPath);
        imagedestroy($img);
    }
}
