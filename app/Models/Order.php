<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['order_number', 'user_id', 'total_price', 'status', 'snap_token'])]
class Order extends Model
{
    // 1. Si Pemegang FK user_id
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    // 2. Si Tabel Utama bagi order_items (Punya Banyak Item)
    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class, 'order_id', 'id');
    }

    protected static function booted()
    {
        static::creating(function ($order) {
            // 1. Ambil order terakhir yang ada di database
            $lastOrder = self::latest('id')->first();

            // 2. Jika belum ada order sama sekali, mulai dari angka 1
            $nextId = $lastOrder ? $lastOrder->id + 1 : 1;

            // 3. Gabungkan menjadi format ORD-angka
            $order->order_number = 'ORD-' . str_pad($nextId, 4, '0', STR_PAD_LEFT);
        });
    }
}
