<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class OrderItemSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('order_items')->insert([
            [
                'order_id' => 1,
                'book_id' => 1,
                'quantity' => 2,
                'price' => 95000,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'order_id' => 2,
                'book_id' => 2,
                'quantity' => 1,
                'price' => 120000,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}