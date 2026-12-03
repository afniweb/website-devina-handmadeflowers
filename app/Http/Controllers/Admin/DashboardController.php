<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Models\WhatsappLog;

class DashboardController extends Controller
{
    public function index()
    {
        $todayOrdersCount = Order::whereDate('created_at', today())->count();
        $pendingOrdersCount = Order::where('status', Order::STATUS_PENDING)->where('is_archived', false)->count();
        $arrangingOrdersCount = Order::where('status', Order::STATUS_ARRANGING)->where('is_archived', false)->count();
        $deliveringOrdersCount = Order::where('status', Order::STATUS_DELIVERING)->where('is_archived', false)->count();
        $totalProductsCount = Product::count();
        $totalCategoriesCount = Category::count();
        $totalCustomersCount = User::where('role', User::ROLE_CUSTOMER)->count();

        $lowStockProducts = Product::with('category')
            ->where('stock', '<=', 10)
            ->orderBy('stock')
            ->take(6)
            ->get();

        $recentOrders = Order::with(['user', 'items'])
            ->where('is_archived', false)
            ->latest()
            ->take(8)
            ->get();

        $recentWaLogs = WhatsappLog::with('order')
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'todayOrdersCount',
            'pendingOrdersCount',
            'arrangingOrdersCount',
            'deliveringOrdersCount',
            'totalProductsCount',
            'totalCategoriesCount',
            'totalCustomersCount',
            'lowStockProducts',
            'recentOrders',
            'recentWaLogs'
        ));
    }
}
