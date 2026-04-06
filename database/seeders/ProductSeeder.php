<?php

namespace Database\Seeders;

use App\Models\category;
use App\Models\products;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        // Buat kategori tambahan jika belum ada
        $categories = [
            ['name' => 'Elektronik', 'slug' => 'elektronik'],
            ['name' => 'Pakaian', 'slug' => 'pakaian'],
            ['name' => 'Makanan', 'slug' => 'makanan'],
            ['name' => 'Aksesoris', 'slug' => 'aksesoris'],
        ];

        foreach ($categories as $cat) {
            category::firstOrCreate(['slug' => $cat['slug']], $cat);
        }

        // Ambil semua kategori
        $elektronik = category::where('slug', 'elektronik')->first()->id;
        $pakaian = category::where('slug', 'pakaian')->first()->id;
        $sepatu = category::where('slug', 'sepatu')->first()->id ?? category::first()->id;
        $makanan = category::where('slug', 'makanan')->first()->id;
        $aksesoris = category::where('slug', 'aksesoris')->first()->id;

        $produk = [
            // Elektronik
            ['category_id' => $elektronik, 'name' => 'Headphone Bluetooth Pro', 'description' => 'Headphone wireless dengan noise cancelling dan bass yang powerful.', 'price' => 350000, 'stock' => 25],
            ['category_id' => $elektronik, 'name' => 'Power Bank 10000mAh', 'description' => 'Portable charger dengan dual USB output dan fast charging.', 'price' => 150000, 'stock' => 40],
            ['category_id' => $elektronik, 'name' => 'Speaker Mini Portable', 'description' => 'Speaker bluetooth kecil dengan suara jernih dan bass kuat.', 'price' => 120000, 'stock' => 30],
            ['category_id' => $elektronik, 'name' => 'Kabel USB Type-C 2m', 'description' => 'Kabel charging fast charge dengan bahan nylon anti kusut.', 'price' => 45000, 'stock' => 100],
            ['category_id' => $elektronik, 'name' => 'Mouse Wireless Ergonomis', 'description' => 'Mouse wireless dengan desain ergonomis dan sensitivitas tinggi.', 'price' => 89000, 'stock' => 50],

            // Pakaian
            ['category_id' => $pakaian, 'name' => 'Kaos Polos Premium', 'description' => 'Kaos cotton combed 30s, nyaman dan adem untuk sehari-hari.', 'price' => 75000, 'stock' => 60],
            ['category_id' => $pakaian, 'name' => 'Hoodie Oversize Unisex', 'description' => 'Hoodie fleece tebal dengan potongan oversize yang trendy.', 'price' => 185000, 'stock' => 35],
            ['category_id' => $pakaian, 'name' => 'Celana Jogger Casual', 'description' => 'Celana jogger dengan bahan stretchy dan kantong zipper.', 'price' => 135000, 'stock' => 45],
            ['category_id' => $pakaian, 'name' => 'Jaket Windbreaker', 'description' => 'Jaket anti angin dan anti air ringan, cocok untuk outdoor.', 'price' => 220000, 'stock' => 20],

            // Sepatu
            ['category_id' => $sepatu, 'name' => 'Sneakers Casual Putih', 'description' => 'Sepatu sneakers minimalis cocok untuk gaya kasual sehari-hari.', 'price' => 280000, 'stock' => 30],
            ['category_id' => $sepatu, 'name' => 'Sepatu Running Sport', 'description' => 'Sepatu lari ringan dengan sol empuk untuk kenyamanan maksimal.', 'price' => 320000, 'stock' => 25],
            ['category_id' => $sepatu, 'name' => 'Sandal Slide Premium', 'description' => 'Sandal slide dengan bantalan empuk dan desain modern.', 'price' => 95000, 'stock' => 55],

            // Makanan
            ['category_id' => $makanan, 'name' => 'Keripik Singkong Pedas', 'description' => 'Keripik renyah dengan bumbu pedas nampol, ukuran jumbo.', 'price' => 25000, 'stock' => 80],
            ['category_id' => $makanan, 'name' => 'Kopi Arabika 250gr', 'description' => 'Biji kopi arabika pilihan dari dataran tinggi, roast medium.', 'price' => 65000, 'stock' => 50],
            ['category_id' => $makanan, 'name' => 'Cokelat Bar Premium', 'description' => 'Cokelat hitam 70% cocoa dengan rasa intense dan creamy.', 'price' => 35000, 'stock' => 70],
            ['category_id' => $makanan, 'name' => 'Granola Mix Sehat', 'description' => 'Campuran oat, kacang, dan buah kering untuk sarapan sehat.', 'price' => 55000, 'stock' => 40],

            // Aksesoris
            ['category_id' => $aksesoris, 'name' => 'Topi Baseball Polos', 'description' => 'Topi baseball dengan bahan katun dan adjustable strap.', 'price' => 49000, 'stock' => 65],
            ['category_id' => $aksesoris, 'name' => 'Tas Selempang Mini', 'description' => 'Tas selempang kecil dengan banyak kompartemen, anti air.', 'price' => 110000, 'stock' => 35],
            ['category_id' => $aksesoris, 'name' => 'Kacamata Hitam UV400', 'description' => 'Kacamata fashion dengan proteksi UV400 dan frame ringan.', 'price' => 78000, 'stock' => 45],
            ['category_id' => $aksesoris, 'name' => 'Dompet Kulit Minimalis', 'description' => 'Dompet slim dari kulit sintetis premium dengan slot kartu.', 'price' => 95000, 'stock' => 40],
        ];

        foreach ($produk as $item) {
            products::create($item);
        }
    }
}
