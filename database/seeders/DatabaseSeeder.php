<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Owner (Admin penuh) & Kasir (Admin terbatas)
        DB::table('users')->insert([
            [
                'name'       => 'Andi (Owner)',
                'username'   => 'owner',
                'password'   => Hash::make('12345'),
                'role'       => 'admin',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name'       => 'Lutfi (Kasir)',
                'username'   => 'kasir',
                'password'   => Hash::make('12345'),
                'role'       => 'kasir',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        // 2. Data Meja Café De'Homebase
        DB::table('mejas')->insert([
            ['nomor_meja' => 'Meja 01', 'kapasitas' => 2, 'status' => 'tersedia', 'created_at' => now(), 'updated_at' => now()],
            ['nomor_meja' => 'Meja 02', 'kapasitas' => 2, 'status' => 'tersedia', 'created_at' => now(), 'updated_at' => now()],
            ['nomor_meja' => 'Meja 03', 'kapasitas' => 4, 'status' => 'tersedia', 'created_at' => now(), 'updated_at' => now()],
            ['nomor_meja' => 'Meja 04', 'kapasitas' => 4, 'status' => 'tersedia', 'created_at' => now(), 'updated_at' => now()],
            ['nomor_meja' => 'Meja 05', 'kapasitas' => 6, 'status' => 'tersedia', 'created_at' => now(), 'updated_at' => now()],
            ['nomor_meja' => 'Meja 06 (WFC)', 'kapasitas' => 4, 'status' => 'tersedia', 'created_at' => now(), 'updated_at' => now()],
        ]);

        // 3. Kategori Menu Café De'Homebase
        DB::table('kategoris')->insert([
            ['id' => 1, 'nama_kategori' => 'Classic Coffee', 'deskripsi' => 'Pilihan kopi klasik, latte, dan teh khas De\'Homebase', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 2, 'nama_kategori' => 'Blend Series', 'deskripsi' => 'Minuman ice blended creamy dan frappuccino', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 3, 'nama_kategori' => 'Mocktail Station', 'deskripsi' => 'Minuman segar mocktail buah dan soda', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 4, 'nama_kategori' => 'Manual Brew', 'deskripsi' => 'Seduhan kopi manual pilihan barista', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 5, 'nama_kategori' => 'Food', 'deskripsi' => 'Menu makanan berat mengenyangkan', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 6, 'nama_kategori' => 'Snack', 'deskripsi' => 'Kudapan ringan teman bersantai dan WFC', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 7, 'nama_kategori' => 'Ice Cream', 'deskripsi' => 'Hidangan penutup es krim', 'created_at' => now(), 'updated_at' => now()],
        ]);

        // 4. Daftar Menu Lengkap Café De'Homebase
        $menus = [
            // Classic Coffee (kategori_id = 1)
            [1, 'Classic Matcha', 23000],
            [1, 'Classic Coklat', 23000],
            [1, 'Classic Lychee Tea', 20000],
            [1, 'Classic Lemon Tea', 20000],
            [1, 'House Tea', 15000],
            [1, 'Lychee Yougurt', 23000],
            [1, 'Red Velvet', 25000],
            [1, 'Vanilla Latte', 25000],
            [1, 'Caramel Latte', 25000],
            [1, 'Caramel Macchiato', 28000],
            [1, 'Moccacino', 28000],
            [1, 'HBS Signature', 20000],
            [1, 'HBS Coffe Cream', 25000],
            [1, 'Butterscotch', 25000],
            [1, 'Espresso', 15000],
            [1, 'Affogato', 20000],
            [1, 'Americano', 20000],
            [1, 'Longblack', 20000],
            [1, 'Café Latte', 25000],
            [1, 'Cappucino', 25000],
            [1, 'Vietnam Drip', 20000],
            [1, 'Sanger Pride', 18000],

            // Blend Series (kategori_id = 2)
            [2, 'Scotch Roast', 38000],
            [2, 'Cheezy Berries', 38000],
            [2, 'Oreo Slurpy', 38000],
            [2, 'Chocolate Affair', 38000],
            [2, 'Matcha Float', 38000],
            [2, 'Cafe Frappuccino', 38000],
            [2, 'Caramel Frappuccino', 38000],
            [2, 'Buttercheese', 38000],
            [2, 'Frappucino', 38000],
            [2, 'Ice Snow White', 38000],

            // Mocktail Station (kategori_id = 3)
            [3, 'Thunder Berrie (CM)', 26000],
            [3, 'Fruity Fusion (CM)', 26000],
            [3, 'Phantom Delight (CM)', 26000],
            [3, 'Ocean Freeze', 26000],
            [3, 'Lavender Bliss', 26000],
            [3, 'Moss Green', 26000],
            [3, 'Virgin Mojito', 26000],

            // Manual Brew (kategori_id = 4)
            [4, 'Coffe Filter (V60)', 25000],
            [4, 'Javanese Coffe', 25000],
            [4, 'Special Bean', 35000],

            // Food (kategori_id = 5)
            [5, 'Nasi Goreng Homebase', 25000],
            [5, 'Mie Goreng Homebase', 20000],
            [5, 'Mie Rebus Indomie', 15000],
            [5, 'Mihun Goreng', 25000],
            [5, 'Nasi Dori Asam Manis', 25000],
            [5, 'Nasi Ayam Lada Hitam', 25000],
            [5, 'Nasi Chicken Pop Cabe Ijo', 25000],
            [5, 'Nasi Chicken Pop Sambal Terasi', 25000],

            // Snack (kategori_id = 6)
            [6, 'Pisang Goreng', 20000],
            [6, 'Ubi Goreng', 18000],
            [6, 'Kentang Goreng', 20000],
            [6, 'Mix Platter', 25000],
            [6, 'Tempe Mendoan', 20000],

            // Ice Cream (kategori_id = 7)
            [7, 'Sundae', 15000],
            [7, 'Double Scoop', 20000],
        ];

        foreach ($menus as $item) {
            DB::table('produks')->insert([
                'kategori_id' => $item[0],
                'nama_produk' => $item[1],
                'harga'       => $item[2],
                'stok'        => 20,
                'deskripsi'   => 'Menu spesial Café De\'Homebase',
                'gambar'      => null,
                'created_at'  => now(),
                'updated_at'  => now(),
            ]);
        }
    }
}
