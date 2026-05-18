<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class MidtransCallbackController extends Controller
{
    use ApiResponse;

    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request)
    {
        try {
            // 1. Ambil data signature key dari Midtrans untuk validasi keamanan
            $serverKey = config('services.midtrans.server_key'); // Diambil dari file config/services.php
            $hashed = hash("sha512", $request->order_id . $request->status_code . $request->gross_amount . $serverKey);

            // 2. Validasi apakah data ini asli dari Midtrans atau kiriman palsu (Hacker Protection)
            if ($hashed !== $request->signature_key) {
                return $this->errorResponse('Signatur tidak valid!', 403);
            }

            // 3. Cari data order berdasarkan nomor pesanan (order_number) sesuai koreksi Baginda
            $order = Order::where('order_number', $request->order_id)->first();
            if (!$order) {
                return $this->errorResponse('Order tidak ditemukan.', 404);
            }

            // 4. Baca status transaksi dari Midtrans
            $transactionStatus = $request->transaction_status;

            // 5. Logika pengubahan status order di database
            if ($transactionStatus == 'settlement' || $transactionStatus == 'capture') {
                // Pembayaran sukses dan uang resmi masuk
                $order->update(['status' => 'paid']);
            } elseif ($transactionStatus == 'pending') {
                // User baru memunculkan kode bayar/QRIS tapi belum transfer
                $order->update(['status' => 'pending']);
            } elseif (in_array($transactionStatus, ['deny', 'expire', 'cancel'])) {
                // Pembayaran batal atau kedaluwarsa
                $order->update(['status' => 'failed']);

                // KEMBALIKAN STOK BUKU ke database secara aman
                foreach ($order->items as $item) {
                    if ($item->book) {
                        $item->book->increment('stock', $item->quantity);
                    }
                }
            }

            return $this->successResponse('Callback processed successfully');
        } catch (\Throwable $th) {
            Log::error('Error pada MidtransCallbackController: ' . $th->getMessage(), [
                'trace' => $th->getTraceAsString()
            ]);

            return $this->errorResponse('Terjadi kesalahan pada server internal', 500);
        }
    }
}
