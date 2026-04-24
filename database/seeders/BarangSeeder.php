<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BarangSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Kosongkan tabel dulu biar ga double
        DB::table('barangs')->truncate();

        DB::table('barangs')->insert([
            [
                'kode_barang' => 'BRG-001',
                'nama_barang' => 'Mukena Artiz',
                'kategori' => 'Mukena',
                'stok' => 40,
                'harga_barang' => 150000,
                'rating' => 5,
                'foto' => 'products/s1.jpg',
                'harga_beli' => 100000,
                'harga_jual' => 150000,
                'tanggal_masuk' => now()->toDateString(),
                'foto_barang' => 'products/s1.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kode_barang' => 'BRG-002',
                'nama_barang' => 'Mukena Religius',
                'kategori' => 'Mukena',
                'stok' => 25,
                'harga_barang' => 200000,
                'rating' => 4,
                'foto' => 'products/s11.jpg',
                'harga_beli' => 150000,
                'harga_jual' => 200000,
                'tanggal_masuk' => now()->toDateString(),
                'foto_barang' => 'products/s11.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kode_barang' => 'BRG-003',
                'nama_barang' => 'Mukena Adem',
                'kategori' => 'Mukena',
                'stok' => 100,
                'harga_barang' => 230000,
                'rating' => 5,
                'foto' => 'products/s4.jpg',
                'harga_beli' => 180000,
                'harga_jual' => 230000,
                'tanggal_masuk' => now()->toDateString(),
                'foto_barang' => 'products/s4.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
