<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'category_id',
    'author_id',
    'title',
    'price',
    'stock',
    'description',
    'image'
])]
class Book extends Model
{
    // Relasi: Buku ini DIMILIKI OLEH sebuah Kategori
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'category_id', 'id');
    }

    // Relasi: Buku ini DIMILIKI OLEH seorang Penulis
    public function author(): BelongsTo
    {
        return $this->belongsTo(Author::class, 'author_id', 'id');
    }
}
