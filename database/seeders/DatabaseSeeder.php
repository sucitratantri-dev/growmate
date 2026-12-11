<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use App\Models\User;
use App\Models\Category;
use App\Models\Product;
use App\Models\Article;
use App\Models\StarterKit;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'admin@growmate.test'],
            [
                'name' => 'Growmate Admin',
                'password' => Hash::make('ChangeMe123!'),
                'role' => 'super_admin',
                'phone' => '6281234567890',
            ]
        );

        User::firstOrCreate(
            ['email' => 'customer@growmate.test'],
            [
                'name' => 'Growmate Customer',
                'password' => Hash::make('ChangeMe123!'),
                'role' => 'customer',
            ]
        );

        $cats = [];

        foreach ([
            'Bibit Sayur',
            'Bibit Buah',
            'Bunga',
            'Pot & Perlengkapan',
            'Media Tanam',
        ] as $name) {
            $cats[$name] = Category::firstOrCreate(
                ['slug' => Str::slug($name)],
                ['name' => $name]
            );
        }

        $items = [
            ['Bibit Pakcoy', 'Bibit Sayur', 12000, 40, 'Mudah', 'Matahari pagi'],
            ['Bibit Tomat', 'Bibit Sayur', 15000, 35, 'Mudah', 'Matahari penuh'],
            ['Bibit Cabai', 'Bibit Sayur', 18000, 25, 'Menengah', 'Matahari penuh'],
            ['Bibit Stroberi', 'Bibit Buah', 22000, 20, 'Menengah', 'Matahari pagi'],
            ['Bibit Kemangi', 'Bunga', 10000, 50, 'Mudah', 'Matahari sebagian'],
            ['Pot Tanam 20 cm', 'Pot & Perlengkapan', 20000, 30, 'Mudah', '-'],
            ['Media Tanam Organik', 'Media Tanam', 15000, 45, 'Mudah', '-'],
        ];

        foreach ($items as $i) {
            Product::firstOrCreate(
                ['slug' => Str::slug($i[0])],
                [
                    'name' => $i[0],
                    'category_id' => $cats[$i[1]]->id,
                    'sku' => 'GM' . str_pad(
                        (string) (Product::count() + 1),
                        5,
                        '0',
                        STR_PAD_LEFT
                    ),
                    'price' => $i[2],
                    'stock' => $i[3],
                    'min_stock' => 5,
                    'difficulty' => $i[4],
                    'sunlight' => $i[5],
                    'description' => 'Produk pilihan Growmate untuk memulai kegiatan berkebun di rumah.',
                    'is_active' => true,
                ]
            );
        }

        Article::firstOrCreate(
            ['slug' => 'memulai-kebun-rumahan'],
            [
                'title' => 'Memulai Kebun Rumahan untuk Pemula',
                'excerpt' => 'Panduan awal memilih tanaman dan menyiapkan media tanam.',
                'body' => 'Mulailah dengan memilih tanaman yang sesuai dengan cahaya dan ruang yang tersedia. Gunakan media tanam yang memiliki drainase baik. Amati kelembapan media sebelum menyiram.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );

        $kits = [
            [
                'name' => 'Fresh Harvest Vegetable Kit',
                'slug' => 'fresh-harvest-vegetable-kit',
                'category' => 'vegetable',
                'description' => 'Mulai kebun sayur rumahan dengan pilihan bibit dan perlengkapan dasar.',
                'price' => 89000,
            ],
            [
                'name' => 'Blooming Days Flower Kit',
                'slug' => 'blooming-days-flower-kit',
                'category' => 'flower',
                'description' => 'Paket pilihan untuk menghadirkan warna dan bunga di rumah.',
                'price' => 99000,
            ],
            [
                'name' => 'Little Balcony Garden Kit',
                'slug' => 'little-balcony-garden-kit',
                'category' => 'balcony',
                'description' => 'Solusi berkebun ringkas untuk balkon dan ruang terbatas.',
                'price' => 119000,
            ],
            [
                'name' => 'Happy Beginner Kit',
                'slug' => 'happy-beginner-kit',
                'category' => 'beginner',
                'description' => 'Paket awal praktis untuk mengenal keseruan berkebun.',
                'price' => 79000,
            ],
        ];

        foreach ($kits as $kit) {
            StarterKit::firstOrCreate(
                ['slug' => $kit['slug']],
                $kit + ['is_active' => true]
            );
        }
    }
}
