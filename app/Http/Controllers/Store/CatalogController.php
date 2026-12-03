<?php

namespace App\Http\Controllers\Store;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductReview;
use App\Services\WhatsAppService;
use Illuminate\Http\Request;

class CatalogController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with('category')->where('is_active', true);

        if ($search = trim((string) $request->input('q'))) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('short_description', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $activeCategory = null;
        if ($categorySlug = $request->input('kategori')) {
            $activeCategory = Category::where('slug', $categorySlug)->first();
            if ($activeCategory) {
                $query->where('category_id', $activeCategory->id);
            }
        }

        if ($request->filled('min_harga')) {
            $query->where('price', '>=', (int) $request->input('min_harga'));
        }

        if ($request->filled('max_harga')) {
            $query->where('price', '<=', (int) $request->input('max_harga'));
        }

        $sort = $request->input('urutkan', 'terlaris');
        match ($sort) {
            'termurah' => $query->orderBy('price', 'asc'),
            'termahal' => $query->orderBy('price', 'desc'),
            'terbaru' => $query->latest(),
            default => $query->orderByDesc('is_best_seller')->orderByDesc('sold_count'),
        };

        $products = $query->paginate(24)->withQueryString();
        $categories = Category::where('is_active', true)->withCount(['products' => fn ($q) => $q->where('is_active', true)])->orderBy('sort_order')->get();

        return view('store.catalog', compact('products', 'categories', 'activeCategory', 'sort'));
    }

    public function show(string $slug, WhatsAppService $waService)
    {
        $product = Product::with(['category', 'reviews.user'])
            ->where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        $relatedProducts = Product::with('category')
            ->where('is_active', true)
            ->where('id', '!=', $product->id)
            ->where('category_id', $product->category_id)
            ->take(4)
            ->get();

        $storePhone = $waService->getStorePhone();

        return view('store.product-detail', compact('product', 'relatedProducts', 'storePhone'));
    }

    public function storeReview(Request $request, Product $product)
    {
        $data = $request->validate([
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'comment' => ['required', 'string', 'max:600'],
        ]);

        ProductReview::create([
            'product_id' => $product->id,
            'user_id' => $request->user()->id,
            'rating' => $data['rating'],
            'comment' => $data['comment'],
        ]);

        $avg = ProductReview::where('product_id', $product->id)->avg('rating');
        $product->update(['rating_avg' => round((float) $avg, 2)]);

        return back()->with('success', 'Terima kasih! Ulasan Anda berhasil ditambahkan.');
    }
}
