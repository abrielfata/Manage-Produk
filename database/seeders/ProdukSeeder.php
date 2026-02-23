<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Produk;

class ProdukSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['nama_produk' => 'Laptop ASUS VivoBook 15', 'kategori' => 'Laptop', 'harga' => 8500000, 'stok' => 12],
            ['nama_produk' => 'Laptop Lenovo IdeaPad 3', 'kategori' => 'Laptop', 'harga' => 7200000, 'stok' => 8],
            ['nama_produk' => 'Laptop HP 14s',           'kategori' => 'Laptop', 'harga' => 6800000, 'stok' => 15],
            ['nama_produk' => 'Laptop Acer Aspire 5',    'kategori' => 'Laptop', 'harga' => 9100000, 'stok' => 6],
            ['nama_produk' => 'Laptop Dell Inspiron 15', 'kategori' => 'Laptop', 'harga' => 11500000, 'stok' => 4],
            ['nama_produk' => 'Laptop MSI Modern 14',    'kategori' => 'Laptop', 'harga' => 13000000, 'stok' => 3],
            ['nama_produk' => 'Laptop MacBook Air M2',   'kategori' => 'Laptop', 'harga' => 18500000, 'stok' => 5],
        ];

        foreach ($data as $item) {
            Produk::create($item);
        }
    }
}