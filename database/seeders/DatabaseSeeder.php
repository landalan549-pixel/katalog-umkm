<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\Review;
use App\Models\Store;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $categories = ['Makanan', 'Minuman', 'Fashion', 'Kerajinan', 'Kecantikan'];

        foreach ($categories as $category) {
            Category::create(['name' => $category]);
        }

        $stores = [
            ['Toko Pempek Bahari', 'Ibu Sari', 'Palembang', 'Pempek asli Palembang dengan rasa khas rumahan.'],
            ['Kopi Nusantara Jaya', 'Pak Rudi', 'Lampung', 'Kopi lokal pilihan dari petani Indonesia.'],
            ['Batik Ayu Collection', 'Ibu Ayu', 'Yogyakarta', 'Batik modern untuk anak muda dan keluarga.'],
            ['Rajut Cantik Handmade', 'Mbak Lina', 'Bandung', 'Produk rajut handmade lucu dan berkualitas.'],
            ['Skincare Herbal Alami', 'Ibu Maya', 'Jakarta', 'Skincare herbal berbahan alami.'],
        ];

        $products = [
            ['Pempek Kapal Selam', 25000, 1, 1],
            ['Tekwan Ikan Tenggiri', 22000, 1, 1],
            ['Kerupuk Ikan Premium', 18000, 1, 1],

            ['Kopi Robusta Lampung', 55000, 2, 2],
            ['Kopi Arabica Gayo', 75000, 2, 2],
            ['Cold Brew UMKM', 20000, 2, 2],

            ['Batik Casual Pria', 120000, 3, 3],
            ['Dress Batik Modern', 150000, 3, 3],
            ['Kemeja Batik Anak', 85000, 3, 3],

            ['Tas Rajut Mini', 65000, 4, 4],
            ['Boneka Rajut Handmade', 50000, 4, 4],
            ['Dompet Rajut', 35000, 4, 4],

            ['Sabun Herbal', 25000, 5, 5],
            ['Serum Wajah Alami', 90000, 5, 5],
            ['Masker Organik', 30000, 5, 5],
        ];

        foreach ($stores as $store) {
            Store::create([
                'name' => $store[0],
                'owner' => $store[1],
                'city' => $store[2],
                'description' => $store[3],
            ]);
        }

        foreach ($products as $index => $item) {
            $product = Product::create([
                'name' => $item[0],
                'price' => $item[1],
                'category_id' => $item[2],
                'store_id' => $item[3],
                'description' => 'Produk UMKM berkualitas, cocok untuk kebutuhan harian dan oleh-oleh.',
                'stock' => rand(10, 100),
                'image' => 'https://picsum.photos/seed/umkm' . $index . '/600/600',
            ]);

            Review::create([
                'product_id' => $product->id,
                'customer_name' => 'Andi',
                'rating' => 5,
                'comment' => 'Produk bagus, kualitas sesuai harga.',
            ]);

            Review::create([
                'product_id' => $product->id,
                'customer_name' => 'Dina',
                'rating' => 4,
                'comment' => 'Pengiriman cepat dan produk memuaskan.',
            ]);
        }
    }
}