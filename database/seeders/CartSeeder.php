<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Cart;
use App\Models\User;
use Illuminate\Database\Seeder;

class CartSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Ambil semua data user dan buku yang sudah ada di database
        $users = User::all();
        $books = Book::all();

        // Antisipasi jika database Anda masih kosong melompong
        if ($users->isEmpty() || $books->isEmpty()) {
            $this->command->warn('Gagal membuat seeder cart: Pastikan sudah ada data Users dan Books terlebih dahulu!');
            return;
        }

        // 2. Loop untuk menyuntikkan data keranjang acak
        // Kita simulasikan ada 5 user acak yang masing-masing punya 1-3 buku di keranjangnya
        foreach ($users->random(min(5, $users->count())) as $user) {
            
            // Pilih 1 sampai 3 jenis buku acak untuk user ini
            $randomBooks = $books->random(rand(1, 3));

            foreach ($randomBooks as $book) {
                // Gunakan updateOrCreate agar jika kombinasi user dan buku sudah ada, 
                // kodenya tidak memicu error duplicate entry! (Sangat Aman)
                Cart::updateOrCreate(
                    [
                        'user_id' => $user->id,
                        'book_id' => $book->id,
                    ],
                    [
                        'quantity' => rand(1, 3), // Jumlah yang dibeli acak antara 1 sampai 3 biji
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]
                );
            }
        }

        $this->command->info('Sukses mengacak isi keranjang belanja untuk beberapa user!');
    }
}