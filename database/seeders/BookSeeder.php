<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BookSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('books')->insert([
            [
                'id' => 1,
                'category_id' => 1, // Fiksi / Fantasi
                'author_id' => 1,   // Tere Liye
                'title' => 'Bumi',
                'price' => 95000,
                'stock' => 20,
                'description' => 'Novel fantasi dunia paralel.',
                'image' => 'bumi.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 2,
                'category_id' => 3, // Pengembangan Diri
                'author_id' => 2,   // James Clear
                'title' => 'Atomic Habits',
                'price' => 120000,
                'stock' => 50,
                'description' => 'Perubahan kecil hasil luar biasa.',
                'image' => 'atomic-habits.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 3,
                'category_id' => 1, // Fiksi / Fantasi
                'author_id' => 1,   // Tere Liye
                'title' => 'Bulan',
                'price' => 95000,
                'stock' => 15,
                'description' => 'Petualangan berlanjut di klan Bulan.',
                'image' => 'bulan.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 4,
                'category_id' => 2, // Sastra / Romantis
                'author_id' => 3,   // Fiersa Besari
                'title' => 'Garis Waktu',
                'price' => 75000,
                'stock' => 30,
                'description' => 'Perjalanan menghapus luka dan kenangan.',
                'image' => 'garis-waktu.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 5,
                'category_id' => 2, // Sastra / Romantis
                'author_id' => 4,   // Dee Lestari
                'title' => 'Perahu Kertas',
                'price' => 88000,
                'stock' => 25,
                'description' => 'Kisah tentang pasang surut pencarian jati diri.',
                'image' => 'perahu-kertas.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 6,
                'category_id' => 4, // Bisnis / Keuangan
                'author_id' => 5,   // Morgan Housel
                'title' => 'The Psychology of Money',
                'price' => 135000,
                'stock' => 40,
                'description' => 'Pelajaran abadi tentang kekayaan dan keserakahan.',
                'image' => 'psychology-of-money.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
