<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;

class AnalyticsController extends Controller
{
    public function index(Request $request)
    {
        $period = $request->input('period', 'monthly');
        if (!in_array($period, ['daily', 'monthly', 'yearly'], true)) {
            $period = 'monthly';
        }

        $validOrdersQuery = Order::where('status', '!=', Order::STATUS_CANCELLED);

        $totalRevenue = (int) (clone $validOrdersQuery)->sum('total_amount');
        $totalSubtotal = (int) (clone $validOrdersQuery)->sum('subtotal');
        $totalCost = (int) (clone $validOrdersQuery)->sum('total_cost');
        $netProfit = max(0, $totalSubtotal - $totalCost);
        $profitMargin = $totalSubtotal > 0 ? round(($netProfit / $totalSubtotal) * 100, 1) : 0;

        $totalOrders = Order::count();
        $completedOrders = Order::where('status', Order::STATUS_COMPLETED)->count();
        $totalCustomers = User::where('role', User::ROLE_CUSTOMER)->count();
        $totalStaff = User::whereIn('role', [User::ROLE_ADMIN, User::ROLE_OWNER])->count();
        $avgOrderValue = $totalOrders > 0 ? (int) round($totalRevenue / max(1, (clone $validOrdersQuery)->count())) : 0;

        // Build Chart Datasets (Daily / Monthly / Yearly)
        $chartLabels = [];
        $chartRevenue = [];
        $chartProfit = [];
        $chartOrders = [];

        if ($period === 'daily') {
            for ($i = 13; $i >= 0; $i--) {
                $date = Carbon::today()->subDays($i);
                $dayOrders = Order::where('status', '!=', Order::STATUS_CANCELLED)
                    ->whereDate('created_at', $date)
                    ->get();
                $chartLabels[] = $date->format('d M');
                $chartRevenue[] = (int) $dayOrders->sum('total_amount');
                $chartProfit[] = max(0, (int) $dayOrders->sum('subtotal') - (int) $dayOrders->sum('total_cost'));
                $chartOrders[] = $dayOrders->count();
            }
        } elseif ($period === 'yearly') {
            for ($i = 2; $i >= 0; $i--) {
                $year = Carbon::now()->subYears($i)->year;
                $yearOrders = Order::where('status', '!=', Order::STATUS_CANCELLED)
                    ->whereYear('created_at', $year)
                    ->get();
                $chartLabels[] = (string) $year;
                $chartRevenue[] = (int) $yearOrders->sum('total_amount');
                $chartProfit[] = max(0, (int) $yearOrders->sum('subtotal') - (int) $yearOrders->sum('total_cost'));
                $chartOrders[] = $yearOrders->count();
            }
        } else {
            for ($i = 11; $i >= 0; $i--) {
                $monthDate = Carbon::now()->startOfMonth()->subMonths($i);
                $monthOrders = Order::where('status', '!=', Order::STATUS_CANCELLED)
                    ->whereYear('created_at', $monthDate->year)
                    ->whereMonth('created_at', $monthDate->month)
                    ->get();
                $chartLabels[] = $monthDate->format('M Y');
                $chartRevenue[] = (int) $monthOrders->sum('total_amount');
                $chartProfit[] = max(0, (int) $monthOrders->sum('subtotal') - (int) $monthOrders->sum('total_cost'));
                $chartOrders[] = $monthOrders->count();
            }
        }

        // Best-Seller & Slow-Moving Products
        $bestSellerProducts = Product::with('category')
            ->orderByDesc('sold_count')
            ->take(5)
            ->get();

        $slowMovingProducts = Product::with('category')
            ->where('is_active', true)
            ->orderBy('sold_count', 'asc')
            ->take(5)
            ->get();

        // Status breakdown
        $statusBreakdown = [];
        foreach (Order::statuses() as $key => $meta) {
            $statusBreakdown[$key] = [
                'meta' => $meta,
                'count' => Order::where('status', $key)->count(),
            ];
        }

        return view('owner.analytics', compact(
            'period',
            'totalRevenue',
            'netProfit',
            'profitMargin',
            'totalOrders',
            'completedOrders',
            'totalCustomers',
            'totalStaff',
            'avgOrderValue',
            'chartLabels',
            'chartRevenue',
            'chartProfit',
            'chartOrders',
            'bestSellerProducts',
            'slowMovingProducts',
            'statusBreakdown'
        ));
    }
}
