<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with('category');

        if ($search = trim((string) $request->input('q'))) {
            $query->where('name', 'like', "%{$search}%");
        }
        if ($categoryId = $request->input('category_id')) {
            $query->where('category_id', $categoryId);
        }
        if ($request->input('stock_filter') === 'low') {
            $query->where('stock', '<=', 10);
        }

        $products = $query->latest()->paginate(10)->withQueryString();
        $categories = Category::orderBy('sort_order')->get();

        return view('admin.products.index', compact('products', 'categories'));
    }

    public function create()
    {
        $categories = Category::where('is_active', true)->orderBy('sort_order')->get();
        return view('admin.products.form', [
            'product' => new Product(),
            'categories' => $categories,
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validateProduct($request);
        $data['price'] = (int) ($data['price'] ?? 0);
        $data['slug'] = $this->generateUniqueSlug($data['name']);
        $data['is_best_seller'] = $request->boolean('is_best_seller');
        $data['is_active'] = $request->boolean('is_active', true);
        $data['available_sizes'] = null;
        $data['available_colors'] = null;

        if (!$request->user()->isOwner()) {
            $data['cost_price'] = (int) round($data['price'] * 0.55);
        }

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('products', 'public');
        } else {
            $data['image'] = 'images/bouquets/flower-bouquet.jpg';
        }

        $gallery = [];
        if ($request->hasFile('gallery_images')) {
            foreach ($request->file('gallery_images') as $file) {
                $gallery[] = $file->store('products/gallery', 'public');
            }
        }
        $data['gallery'] = $gallery;

        unset($data['gallery_images'], $data['size_names'], $data['size_deltas'], $data['size_notes'], $data['color_names'], $data['color_hexes'], $data['remove_gallery']);

        Product::create($data);

        return redirect()->route('admin.products.index')
            ->with('success', 'Produk bouquet baru berhasil disimpan ke database dan langsung tampil di katalog.');
    }

    public function edit(Product $product)
    {
        $categories = Category::orderBy('sort_order')->get();
        return view('admin.products.form', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product)
    {
        $data = $this->validateProduct($request);
        $data['price'] = (int) ($data['price'] ?? 0);
        if ($product->name !== $data['name']) {
            $data['slug'] = $this->generateUniqueSlug($data['name'], $product->id);
        }
        $data['is_best_seller'] = $request->boolean('is_best_seller');
        $data['is_active'] = $request->boolean('is_active', true);
        $data['available_sizes'] = null;
        $data['available_colors'] = null;

        if (!$request->user()->isOwner()) {
            unset($data['cost_price']);
        }

        if ($request->hasFile('image')) {
            if ($product->image && !str_starts_with($product->image, 'images/')) {
                Storage::disk('public')->delete($product->image);
            }
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        // Manage existing gallery removals + new uploads
        $gallery = is_array($product->gallery) ? $product->gallery : [];
        $removeList = (array) $request->input('remove_gallery', []);
        if (!empty($removeList)) {
            $gallery = array_values(array_filter($gallery, function ($path) use ($removeList) {
                if (in_array($path, $removeList, true)) {
                    if (!str_starts_with($path, 'images/')) {
                        Storage::disk('public')->delete($path);
                    }
                    return false;
                }
                return true;
            }));
        }

        if ($request->hasFile('gallery_images')) {
            foreach ($request->file('gallery_images') as $file) {
                $gallery[] = $file->store('products/gallery', 'public');
            }
        }
        $data['gallery'] = $gallery;

        unset($data['gallery_images'], $data['size_names'], $data['size_deltas'], $data['size_notes'], $data['color_names'], $data['color_hexes'], $data['remove_gallery']);

        $product->update($data);

        return redirect()->route('admin.products.index')
            ->with('success', 'Perubahan produk "' . $product->name . '" otomatis tersimpan ke database & diperbarui di katalog.');
    }

    public function quickStock(Request $request, Product $product)
    {
        $data = $request->validate([
            'stock' => ['required', 'integer', 'min:0', 'max:9999'],
            'price' => ['nullable', 'integer', 'min:0'],
        ]);

        $payload = ['stock' => $data['stock']];
        if (array_key_exists('price', $data)) {
            $payload['price'] = (int) ($data['price'] ?? 0);
        }

        $product->update($payload);

        $priceText = $product->has_price ? 'Rp ' . number_format((int) $product->price, 0, ',', '.') : 'Tanpa Harga';
        return back()->with(
            'success',
            'Data "' . $product->name . '" diperbarui di database (Harga: ' . $priceText . ', Stok: ' . $product->stock . ').'
        );
    }

    public function destroy(Product $product)
    {
        $product->delete();
        return redirect()->route('admin.products.index')
            ->with('success', 'Produk "' . $product->name . '" berhasil diarsipkan dari katalog.');
    }

    protected function validateProduct(Request $request): array
    {
        return $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:180'],
            'short_description' => ['nullable', 'string', 'max:280'],
            'description' => ['required', 'string'],
            'price' => ['nullable', 'integer', 'min:0'],
            'cost_price' => ['nullable', 'integer', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
            'image' => ['nullable', 'image', 'max:5120'],
            'gallery_images.*' => ['nullable', 'image', 'max:5120'],
        ]);
    }

    protected function extractSizes(Request $request): array
    {
        $names = (array) $request->input('size_names', []);
        $deltas = (array) $request->input('size_deltas', []);
        $notes = (array) $request->input('size_notes', []);

        $sizes = [];
        foreach ($names as $i => $name) {
            $cleanName = trim((string) $name);
            if ($cleanName === '') {
                continue;
            }
            $sizes[] = [
                'name' => $cleanName,
                'delta' => max(0, (int) ($deltas[$i] ?? 0)),
                'note' => trim((string) ($notes[$i] ?? '')),
            ];
        }

        return count($sizes) > 0 ? $sizes : [
            ['name' => 'Small', 'delta' => 0, 'note' => 'Ringkas & manis (±25 cm)'],
            ['name' => 'Medium', 'delta' => 45000, 'note' => 'Proporsi ideal favorit (±35 cm)'],
            ['name' => 'Large', 'delta' => 95000, 'note' => 'Megah & berkesan (±48 cm)'],
        ];
    }

    protected function extractColors(Request $request): array
    {
        $names = (array) $request->input('color_names', []);
        $hexes = (array) $request->input('color_hexes', []);

        $colors = [];
        foreach ($names as $i => $name) {
            $cleanName = trim((string) $name);
            if ($cleanName === '') {
                continue;
            }
            $hex = trim((string) ($hexes[$i] ?? '#F3E5D0'));
            if (!preg_match('/^#[0-9A-Fa-f]{6}$/', $hex)) {
                $hex = '#F3E5D0';
            }
            $colors[] = [
                'name' => $cleanName,
                'hex' => $hex,
            ];
        }

        return count($colors) > 0 ? $colors : [
            ['name' => 'Cream Ivory', 'hex' => '#F3E5D0'],
            ['name' => 'Pure White', 'hex' => '#FFFFFF'],
            ['name' => 'Champagne Gold', 'hex' => '#D8BF9F'],
        ];
    }

    protected function generateUniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name);
        $slug = $base;
        $counter = 1;
        while (
            Product::withTrashed()
                ->where('slug', $slug)
                ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = $base . '-' . $counter++;
        }
        return $slug;
    }
}
