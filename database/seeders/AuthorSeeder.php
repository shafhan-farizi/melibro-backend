<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class AuthorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('authors')->insert([
            [
                'id' => 1,
                'name' => 'Tere Liye',
                'slug' => Str::slug('Tere Liye'),
                'bio' => 'Penulis novel produktif asal Indonesia.',
                'photo' => 'tere-liye.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 2,
                'name' => 'James Clear',
                'slug' => Str::slug('James Clear'),
                'bio' => 'Penulis internasional pakar kebiasaan.',
                'photo' => 'james-clear.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 3,
                'name' => 'Fiersa Besari',
                'slug' => Str::slug('Fiersa Besari'),
                'bio' => 'Penulis, pemusik, dan petualang Indonesia.',
                'photo' => 'fiersa-besari.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 4,
                'name' => 'Dee Lestari',
                'slug' => Str::slug('Dee Lestari'),
                'bio' => 'Penulis seri terkenal Supernova dan Rapijali.',
                'photo' => 'dee-lestari.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 5,
                'name' => 'Morgan Housel',
                'slug' => Str::slug('Morgan Housel'),
                'bio' => 'Mantan jurnalis Wall Street Journal dan pakar keuangan.',
                'photo' => 'morgan-housel.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
