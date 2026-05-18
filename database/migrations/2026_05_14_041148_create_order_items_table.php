<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')
                ->constrained('orders', 'id', 'order_items_orders_id')
                ->cascadeOnDelete();
            $table->foreignId('book_id')
                ->nullable()
                ->constrained('books', 'id', 'order_items_books_id')
                ->nullOnDelete();
            $table->unsignedInteger('quantity');
            $table->unsignedInteger('price'); // Harga buku SAAT DIBELI (Penting jika suatu hari harga buku asli berubah/naik)
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('order_items');
    }
};
