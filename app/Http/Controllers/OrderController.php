<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\User;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Midtrans\Config;
use Midtrans\Snap;
use Illuminate\Support\Str;

class OrderController extends Controller
{
    use ApiResponse;

    public function adminIndex(): JsonResponse
    {
        try {
            $orders = Order::with('user', 'items.book')->latest()->take(5)->get();

            if ($orders->isEmpty()) {
                return $this->successResponse('Transaksi masih kosong.', []);
            }

            return $this->successResponse('Riwayat transaksi berhasil diambil.', $orders);
        } catch (\Throwable $th) {
            Log::error('Error pada OrderController@adminIndex: ' . $th->getMessage(), ['trace' => $th->getTraceAsString()]);
            return $this->errorResponse('Terjadi kesalahan pada server.', 500);
        }
    }

    public function updateStatus(string $id, Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'status' => 'required|in:paid,pending,failed'
        ]);
    
        if ($validator->fails()) {
            return $this->errorResponse('Validasi gagal.', 422, $validator->errors());
        }
        try {
            $order = Order::find($id);
            $order->update([
                'status' => $request->status
            ]);
    
            return $this->successResponse('Order status updated successfully!', $order);
        } catch (\Throwable $th) {
            Log::error('Error pada OrderController@updateStatus: ' . $th->getMessage(), ['trace' => $th->getTraceAsString()]);
            return $this->errorResponse('Terjadi kesalahan pada server.', 500);
        }
    }

    public function index(): JsonResponse
    {
        try {
            $userId = Auth::id();
            $orders = Order::where('user_id', $userId)->latest()->get();

            if ($orders->isEmpty()) {
                return $this->successResponse('Transaksi anda masih kosong.', []);
            }

            return $this->successResponse('Riwayat transaksi berhasil diambil.', $orders);
        } catch (\Throwable $th) {
            Log::error('Error pada OrderController@index: ' . $th->getMessage(), ['trace' => $th->getTraceAsString()]);
            return $this->errorResponse('Terjadi kesalahan pada server.', 500);
        }
    }

    public function show(string $id): JsonResponse
    {
        try {
            $userId = Auth::id();
            $order = Order::where('user_id', $userId)->find($id);

            if (!$order) {
                return $this->errorResponse('Transaksi tidak ditemukan.', 404);
            }

            return $this->successResponse('Riwayat transaksi berhasil diambil.', $order);
        } catch (\Throwable $th) {
            Log::error('Error pada OrderController@show: ' . $th->getMessage(), ['trace' => $th->getTraceAsString()]);
            return $this->errorResponse('Terjadi kesalahan pada server.', 500);
        }
    }

    public function checkout(Request $request): JsonResponse
    {
        // TODO: besok pagi
        try {
            // 1. ambil data Cart
            $userId = Auth::id();
            $carts = Cart::with('book')
                ->where('user_id', $userId)->get();

            if ($carts->isEmpty()) {
                return $this->successResponse('Transaksi anda masih kosong.', []);
            }

            // 2. memulai DB::beginTransactions()
            DB::beginTransaction();

            // 3. hitung total harga dan ubah Cart menjadi Order
            $totalPrice = 0;

            foreach ($carts as $cart) {
                if ($cart->book->stock < $cart->quantity) {
                    DB::rollBack();

                    return $this->errorResponse("Stok buku {$cart->book->title} tidak mencukupi untuk diproses", 400);
                }

                $totalPrice += ($cart->book->price * $cart->quantity);
            }

            $order = Order::create([
                'user_id' => $userId,
                'total_price' => $totalPrice
            ]);

            // 4. buat OrderItem untuk detail Order dan potong stok buku
            foreach ($carts as $cart) {
                $orderItem = OrderItem::create([
                    'order_id' => $order->id,
                    'book_id' => $cart->book_id,
                    'quantity' => $cart->quantity,
                    'price' => $cart->book->price
                ]);

                $cart->book->decrement('stock', $cart->quantity);
            }

            $user = Auth::user();

            // 5. konfigurasi midtrans
            Config::$serverKey = config('services.midtrans.server_key');
            Config::$isProduction = false;
            Config::$isSanitized = true;
            Config::$is3ds = true;

            $itemDetails = [];
            foreach ($carts as $cart) {
                $itemDetails[] = [
                    'id'       => (string) $cart->book_id,
                    'price'    => (int) $cart->book->price,
                    'quantity' => (int) $cart->quantity,
                    'name'     => (string) Str::limit($cart->book->title, 40),
                ];
            }

            // 2. Masukkan ke dalam params lengkap
            $params = [
                'transaction_details' => [
                    'order_id' => (string) $order->order_number,
                    'gross_amount' => (int) $totalPrice,
                ],
                'item_details' => $itemDetails,
                'customer_details' => [
                    'first_name' => (string) trim(Auth::user()->name),
                    'email'      => (string) trim(Auth::user()->email)
                ]
            ];

            $snapToken = Snap::getSnapToken($params);

            if (!$snapToken) {
                DB::rollBack();
                return $this->errorResponse('Gagal membuat token pembayaran dari Midtrans.', 500);
            }

            $order->update([
                'status' => 'pending',
                'snap_token' => $snapToken
            ]);


            // 6. hapus isi cart dan DB::commit()
            Cart::where('user_id', $userId)->delete();
            DB::commit();

            return $this->successResponse('Checkout berhasil, silakan lakukan pembayaran.', [
                'order_id' => $order->id,
                'total_price' => $order->total_price,
                'snap_token' => $snapToken
            ]);
        } catch (\Throwable $th) {
            DB::rollBack();

            Log::error('Error pada OrderController@checkout: ' . $th->getMessage(), ['trace' => $th->getTraceAsString()]);
            return $this->errorResponse('Terjadi kesalahan pada server.', 500);
        }
    }

    public function paymentPage(string $id)
    {
        // Cari data order berdasarkan ID
        $order = Order::find($id);

        if (!$order || !$order->snap_token) {
            return abort(404, 'Token pembayaran tidak ditemukan.');
        }

        // Panggil file pay.blade.php sambil membawa variabel snapToken
        return view('MidtransSimulation', [
            'snapToken' => $order->snap_token
        ]);
    }
}
