<?php

namespace App\Http\Controllers\Store;

use App\Http\Controllers\Controller;
use App\Models\StoreReview;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class StoreReviewController extends Controller
{
    public function adminIndex(Request $request)
    {
        if (!Schema::hasTable('customer_reviews')) {
            Artisan::call('migrate', ['--force' => true]);
        }

        $query = StoreReview::with('user')->latest();

        if ($rating = $request->input('rating')) {
            $query->where('rating', (int) $rating);
        }

        if ($search = trim((string) $request->input('q'))) {
            $query->where(function ($q) use ($search) {
                $q->where('reviewer_name', 'like', "%{$search}%")
                    ->orWhere('comment', 'like', "%{$search}%")
                    ->orWhere('service_tag', 'like', "%{$search}%");
            });
        }

        $reviews = $query->paginate(20)->withQueryString();
        $totalReviews = StoreReview::count();
        $avgRating = $totalReviews > 0 ? round((float) StoreReview::avg('rating'), 1) : 0.0;

        return view('admin.reviews.index', compact('reviews', 'totalReviews', 'avgRating'));
    }

    public function store(Request $request)
    {
        if (!Schema::hasTable('customer_reviews')) {
            Artisan::call('migrate', ['--force' => true]);
        }

        $validated = $request->validate([
            'reviewer_name' => ['required', 'string', 'min:2', 'max:120'],
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'service_tag' => ['nullable', 'string', 'max:80'],
            'comment' => ['required', 'string', 'min:2', 'max:1200'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
        ], [
            'reviewer_name.required' => 'Mohon isi nama Anda.',
            'reviewer_name.min' => 'Nama minimal 2 karakter.',
            'rating.required' => 'Mohon pilih jumlah bintang terlebih dahulu.',
            'comment.required' => 'Mohon tulis ulasan pengalaman Anda.',
            'comment.min' => 'Ulasan minimal 2 karakter.',
            'photo.image' => 'File foto harus berupa gambar (JPG/PNG/WEBP).',
            'photo.max' => 'Ukuran foto maksimal 3 MB.',
        ]);

        $photoPath = null;
        if ($request->hasFile('photo')) {
            $dir = public_path('images/reviews');
            if (!File::isDirectory($dir)) {
                File::makeDirectory($dir, 0755, true);
            }
            $file = $request->file('photo');
            $filename = 'review-' . now()->format('YmdHis') . '-' . Str::random(6) . '.' . $file->getClientOriginalExtension();
            $file->move($dir, $filename);
            $photoPath = 'images/reviews/' . $filename;
        }

        StoreReview::create([
            'user_id' => Auth::id(),
            'reviewer_name' => trim($validated['reviewer_name']),
            'rating' => (int) $validated['rating'],
            'service_tag' => $validated['service_tag'] ?: null,
            'comment' => trim($validated['comment']),
            'photo' => $photoPath,
            'is_approved' => true,
        ]);

        return redirect(route('home') . '#ulasan-pembeli')
            ->with('review_success', 'Terima kasih! Ulasan Anda sudah otomatis tersimpan di database dan langsung tampil di bawah ini.');
    }

    public function helpful(Request $request, StoreReview $storeReview)
    {
        $voted = $request->session()->get('helpful_store_reviews', []);

        if (!in_array($storeReview->id, $voted, true)) {
            $storeReview->increment('helpful_count');
            $voted[] = $storeReview->id;
            $request->session()->put('helpful_store_reviews', $voted);
        }

        if ($request->expectsJson()) {
            return response()->json([
                'helpful_count' => $storeReview->fresh()->helpful_count,
                'voted' => true,
            ]);
        }

        return redirect(route('home') . '#ulasan-pembeli');
    }

    public function destroy(Request $request, StoreReview $storeReview)
    {
        if ($storeReview->photo && str_starts_with($storeReview->photo, 'images/reviews/')) {
            $full = public_path($storeReview->photo);
            if (File::exists($full)) {
                File::delete($full);
            }
        }

        $storeReview->delete();

        if ($request->input('from') === 'admin') {
            return redirect()->route('admin.store-reviews.index')
                ->with('success', 'Ulasan pembeli berhasil dihapus dari database.');
        }

        return redirect(route('home') . '#ulasan-pembeli')
            ->with('review_success', 'Ulasan berhasil dihapus.');
    }
}
