<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Cart;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class CartController extends Controller
{
    use ApiResponse;

    /**
     * Display a listing of the resource.
     */
    public function index(): JsonResponse
    {
        try {
            $userId = Auth::id();

            $carts = Cart::with('book')
                ->where('user_id', $userId)
                ->get();

            if ($carts->isEmpty()) {
                return $this->successResponse('Keranjang belanja anda masih kosong.', []);
            }

            return $this->successResponse('Data keranjang berhasil diambil.', $carts);
        } catch (\Throwable $th) {
            Log::error('Error pada CartController@index: ' . $th->getMessage(), ['trace' => $th->getTraceAsString()]);
            return $this->errorResponse('Terjadi kesalahan pada server', 500);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'book_id' => 'required|integer|exists:books,id',
            'quantity' => 'required|integer|min:1', // Ditambahkan integer & min:1 agar lebih aman
        ]);
    
        if ($validator->fails()) {
            return $this->errorResponse('Validasi gagal.', 422, $validator->errors());
        }
    
        try {
            $userId = Auth::id();
            $bookId = $request->book_id;
            $qtyInput = $request->quantity;

            // cek stok buku, mencukupi atau tidak
            $book = Book::find($bookId);
            if (!$book) {
                return $this->errorResponse('Buku tidak ditemukan.', 404);
            }

            if ($book->stock < $qtyInput) {
                return $this->errorResponse('Stok buku tidak mencukupi.', 400);
            }

            // cek apakah buku sudah dikeranjang
            $cartItem = Cart::where('user_id', $userId)
                ->where('book_id', $bookId)
                ->first();

            if ($cartItem) {
                // jika ada: cek apakah stok mencukupi jika ditambah qty baru
                if ($book->stock < ($cartItem->quantity + $qtyInput)) {
                    return $this->errorResponse('Gagal menambah, total di keranjang melebihi stok toko', 400);
                }

                // tambah qty jika stok buku > cart qty
                $cartItem->increment('quantity', $qtyInput);
                $cartItem->refresh(); // refresh agar data sinkron

                return $this->successResponse('Jumlah buku di keranjang berhasil ditambah', $cartItem);
            }

            $cart = Cart::create([
                'user_id' => $userId,
                'book_id' => $bookId,
                'quantity' => $qtyInput,
            ]);

            return $this->successResponse('Buku berhasil dimasukkan ke keranjang.', $cart, 201);
        } catch (\Throwable $th) {
            Log::error('Error pada CartController@store: ' . $th->getMessage(), ['trace' => $th->getTraceAsString()]);
            return $this->errorResponse('Terjadi kesalahan pada server', 500);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id): JsonResponse
    {
        try {
            $validator = Validator::make($request->all(), [
                'quantity' => 'required|integer|min:1'
            ]);

            if ($validator->fails()) {
                return $this->errorResponse('Validasi gagal.', 422, $validator->errors());
            }

            $userId = Auth::id();
            $qtyInput = $request->quantity;

            $cart = Cart::where('user_id', $userId)
                ->find($id);

            if (!$cart) {
                return $this->errorResponse('Data keranjang tidak ditemukan.', 404);
            }

            // cek stok buku, mencukupi atau tidak
            $book = Book::find($cart->book_id);
            if (!$book) {
                return $this->errorResponse('Data buku dari item keranjang ini tidak ditemukan.', 404);
            }

            if ($book->stock < $qtyInput) {
                return $this->errorResponse('Stok buku tidak mencukupi.', 400);
            }

            $cart->update([
                'quantity' => $qtyInput
            ]);

            return $this->successResponse('Data keranjang berhasil diperbarui.', $cart);
        } catch (\Throwable $th) {
            Log::error('Error pada CartController@update: ' . $th->getMessage(), ['trace' => $th->getTraceAsString()]);
            return $this->errorResponse('Terjadi kesalahan pada server', 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id): JsonResponse
    {
        try {
            $userId = Auth::id();

            $cart = Cart::where('user_id', $userId)
                ->find($id);

            if (!$cart) {
                return $this->errorResponse('Data keranjang tidak ditemukan.', 404);
            }

            $cart->delete();

            return $this->successResponse('Item berhasil dihapus dari keranjang.');
        } catch (\Throwable $th) {
            Log::error('Error pada CartController@destroy: ' . $th->getMessage(), ['trace' => $th->getTraceAsString()]);
            return $this->errorResponse('Terjadi kesalahan pada server', 500);
        }
    }

    /**
     * Clear all resources from storage.
     */
    public function clear(): JsonResponse 
    {
        try {
            $userId = Auth::id();

            Cart::where('user_id', $userId)->delete();

            return $this->successResponse('Semua isi keranjang berhasil dikosongkan.');
        } catch (\Throwable $th) {
            Log::error('Error pada CartController@clear: ' . $th->getMessage(), ['trace' => $th->getTraceAsString()]);
            return $this->errorResponse('Terjadi kesalahan pada server', 500);
        }
    }
}