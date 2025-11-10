<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //Masukkan 10 data produk
        DB::table('products')->insert([
            ['name' => 'Produk 1', 'description' => 'Ini deskripsi produk 1.'],
            ['name' => 'Produk 2', 'description' => 'Ini deskripsi produk 2.'],
            ['name' => 'Produk 3', 'description' => 'Ini deskripsi produk 3.'],
            ['name' => 'Produk 4', 'description' => 'Ini deskripsi produk 4.'],
            ['name' => 'Produk 5', 'description' => 'Ini deskripsi produk 5.'],
            ['name' => 'Produk 6', 'description' => 'Ini deskripsi produk 6.'],
            ['name' => 'Produk 7', 'description' => 'Ini deskripsi produk 7.'],
            ['name' => 'Produk 8', 'description' => 'Ini deskripsi produk 8.'],
            ['name' => 'Produk 9', 'description' => 'Ini deskripsi produk 9.'],
            ['name' => 'Produk 10', 'description' => 'Ini deskripsi produk 10.'],
        ]);
    }
}
