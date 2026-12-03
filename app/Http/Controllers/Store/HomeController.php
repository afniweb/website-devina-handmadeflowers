<?php

namespace App\Http\Controllers\Store;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use App\Models\Category;
use App\Models\Product;
use App\Models\StoreReview;
use Illuminate\Support\Facades\Schema;

class HomeController extends Controller
{
    public function index()
    {
        $banners = Banner::where('is_active', true)->orderBy('sort_order')->get();
        $featuredCategories = Category::where('is_active', true)
            ->where('is_featured', true)
            ->orderBy('sort_order')
            ->take(6)
            ->get();

        $bestSellers = Product::with('category')
            ->where('is_active', true)
            ->orderByDesc('is_best_seller')
            ->orderByDesc('sold_count')
            ->take(8)
            ->get();

        $storeReviews = collect();
        $reviewStats = [
            'count' => 0,
            'avg' => 0.0,
            'breakdown' => [5 => 0, 4 => 0, 3 => 0, 2 => 0, 1 => 0],
            'percentages' => [5 => 0, 4 => 0, 3 => 0, 2 => 0, 1 => 0],
        ];

        if (Schema::hasTable('customer_reviews')) {
            $storeReviews = StoreReview::with('user')
                ->where('is_approved', true)
                ->latest()
                ->get();

            $count = $storeReviews->count();
            $avg = $count > 0 ? round((float) $storeReviews->avg('rating'), 1) : 0.0;
            $breakdown = [5 => 0, 4 => 0, 3 => 0, 2 => 0, 1 => 0];
            foreach ($storeReviews as $r) {
                $star = max(1, min(5, (int) $r->rating));
                $breakdown[$star]++;
            }
            $percentages = [];
            foreach ($breakdown as $star => $qty) {
                $percentages[$star] = $count > 0 ? (int) round(($qty / $count) * 100) : 0;
            }

            $reviewStats = [
                'count' => $count,
                'avg' => $avg,
                'breakdown' => $breakdown,
                'percentages' => $percentages,
            ];
        }

        $votedReviewIds = session('helpful_store_reviews', []);

        return view('store.home', compact(
            'banners',
            'featuredCategories',
            'bestSellers',
            'storeReviews',
            'reviewStats',
            'votedReviewIds'
        ));
    }

    public function about()
    {
        return view('store.about');
    }
}
