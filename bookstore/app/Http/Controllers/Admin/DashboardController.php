<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Book;
use App\Models\User;
use App\Models\Review;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'totalOrders' => Order::count(),
            'pendingOrders' => Order::where('status', 'pending')->count(),
            'totalBooks' => Book::count(),
            'totalUsers' => User::where('is_admin', false)->count(),
            'totalRevenue' => Order::where('payment_status', 'paid')->sum('total'),
            'totalReviews' => Review::count(),
            'recentOrders' => Order::with('user')->latest()->take(5)->get(),
            'topSellingBooks' => Book::with(['author', 'orderItems'])->withCount('orderItems')->orderBy('order_items_count', 'desc')->take(5)->get(),
        ];

        return view('admin.dashboard', compact('stats'));
    }
}
