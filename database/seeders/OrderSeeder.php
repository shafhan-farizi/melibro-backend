<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class OrderSeeder extends Seeder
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
            $this->command->warn('Gagal membuat seeder order: Pastikan sudah ada data Users dan Books terlebih dahulu!');
            return;
        }

        // 2. Loop untuk membuat 15 data transaksi acak
        for ($i = 1; $i <= 15; $i++) {
            
            // Pilih user secara acak untuk pemilik order ini
            $randomUser = $users->random();
            
            // Tentukan status acak (70% paid, 30% pending) untuk variasi testing
            $status = (rand(1, 10) <= 7) ? 'paid' : 'pending';

            // Buat data induk Order terlebih dahulu dengan total harga sementara 0
            $order = Order::create([
                'order_number' => 'ORD-' . strtoupper(Str::random(6)),
                'user_id' => $randomUser->id,
                'total_price' => 0, 
                'status' => $status,
                'snap_token' => $status === 'pending' ? 'Bukan-Token-Asli-' . Str::random(20) : null,
                'created_at' => now()->subDays(rand(1, 30)), // Tanggal acak sebulan ke belakang agar realistis
                'updated_at' => now()
            ]);

            $totalPrice = 0;
            
            // Setiap 1 order, kita isi dengan 1 sampai 3 jenis buku acak di dalamnya
            $randomBooksForItems = $books->random(rand(1, 3));

            foreach ($randomBooksForItems as $book) {
                $quantity = rand(1, 2); // Jumlah buku yang dibeli antara 1 atau 2 biji
                $subTotal = $book->price * $quantity;
                
                // Masukkan ke tabel anak (order_items)
                OrderItem::create([
                    'order_id' => $order->id,
                    'book_id' => $book->id,
                    'quantity' => $quantity,
                    'price' => $book->price // Mengunci harga beli saat itu sesuai harga asli buku
                ]);

                $totalPrice += $subTotal;
            }

            // Update kembali total_price pada data induk sesuai hasil hitungan asli itemnya
            $order->update([
                'total_price' => $totalPrice
            ]);
        }

        $this->command->info('Sukses membuat 15 data seeder transaksi beserta detail itemnya!');
    }
}