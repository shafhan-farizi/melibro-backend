<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        DB::table('categories')->insert([
            [
                'id' => 1,
                'name' => 'Fantasi & Fiksi',
                'slug' => Str::slug('Fantasi & Fiksi'),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 2,
                'name' => 'Sastra & Romantis',
                'slug' => Str::slug('Sastra & Romantis'),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 3,
                'name' => 'Pengembangan Diri',
                'slug' => Str::slug('Pengembangan Diri'),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 4,
                'name' => 'Bisnis & Keuangan',
                'slug' => Str::slug('Bisnis & Keuangan'),
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
