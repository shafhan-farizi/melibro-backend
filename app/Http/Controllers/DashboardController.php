<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Order;
use App\Models\User;
use Illuminate\Http\Request;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;

class DashboardController extends Controller
{
    use ApiResponse;

    public function index(): JsonResponse
    {
        // Mengambil summary data
        $totalBooks = Book::count();
        $totalUsers = User::where('role', 'user')->count();
        $totalRevenue = Order::where('status', 'paid')->sum('total_price');
        $ordersToday = Order::whereDate('created_at', now())->count();

        // Mengambil data untuk tabel "Recent Orders"
        $recentOrders = Order::with('user')
            ->latest()
            ->take(5)
            ->get();

        $data = [
            'stats' => [
                'total_books' => $totalBooks,
                'total_users' => $totalUsers,
                'total_revenue' => $totalRevenue,
                'orders_today' => $ordersToday,
            ],
            'recent_orders' => $recentOrders
        ];

        return $this->successResponse('Data dashboard berhasil diambil.', $data);
    }
}
