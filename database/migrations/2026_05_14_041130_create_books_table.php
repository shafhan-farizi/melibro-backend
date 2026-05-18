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
        Schema::create('books', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')
                ->nullable()
                ->constrained('categories', 'id', 'books_categories_id')
                ->nullOnDelete();
            $table->foreignId('author_id')
                ->nullable()
                ->constrained('authors', 'id', 'books_authors_id')
                ->nullOnDelete();
            $table->string('title');
            $table->unsignedInteger('price')
                ->default(0);
            $table->unsignedInteger('stock')
                ->default(0);
            $table->text('description')
                ->nullable();
            $table->string('image')
                ->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('books');
    }
};
