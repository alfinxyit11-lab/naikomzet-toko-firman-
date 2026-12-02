<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

class ProductController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Admin/Products', [
            'products' => Product::with('category')->latest()->get(),
            'categories' => Category::orderBy('sort_order')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:160'],
            'unit' => ['required', 'string', 'max:80'],
            'price' => ['required', 'integer', 'min:0'],
            'wholesale_min_qty' => ['required', 'integer', 'min:1'],
            'wholesale_price' => ['required', 'integer', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
            'description' => ['nullable', 'string', 'max:2000'],
            'is_featured' => ['boolean'],
            'is_active' => ['boolean'],
            'image_file' => ['nullable', 'image', 'max:4096'],
            'image_url' => ['nullable', 'string', 'max:255'],
        ]);

        $imagePath = $validated['image_url'] ?: '/images/produk/beras.png';
        if ($request->hasFile('image_file')) {
            $file = $request->file('image_file');
            $filename = Str::slug($validated['name']) . '-' . time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('images/produk'), $filename);
            $imagePath = '/images/produk/' . $filename;
        }

        $slug = Str::slug($validated['name']);
        if (Product::where('slug', $slug)->exists()) {
            $slug .= '-' . time();
        }

        Product::create([
            'category_id' => $validated['category_id'],
            'name' => $validated['name'],
            'slug' => $slug,
            'unit' => $validated['unit'],
            'price' => $validated['price'],
            'wholesale_min_qty' => $validated['wholesale_min_qty'],
            'wholesale_price' => $validated['wholesale_price'],
            'stock' => $validated['stock'],
            'image' => $imagePath,
            'description' => $validated['description'] ?? '',
            'is_featured' => (bool) ($validated['is_featured'] ?? false),
            'is_active' => (bool) ($validated['is_active'] ?? true),
        ]);

        return back()->with('success', 'Produk berhasil ditambahkan.');
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:160'],
            'unit' => ['required', 'string', 'max:80'],
            'price' => ['required', 'integer', 'min:0'],
            'wholesale_min_qty' => ['required', 'integer', 'min:1'],
            'wholesale_price' => ['required', 'integer', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
            'description' => ['nullable', 'string', 'max:2000'],
            'is_featured' => ['boolean'],
            'is_active' => ['boolean'],
            'image_file' => ['nullable', 'image', 'max:4096'],
            'image_url' => ['nullable', 'string', 'max:255'],
        ]);

        $imagePath = $validated['image_url'] ?: $product->image;
        if ($request->hasFile('image_file')) {
            $file = $request->file('image_file');
            $filename = Str::slug($validated['name']) . '-' . time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('images/produk'), $filename);
            $imagePath = '/images/produk/' . $filename;
        }

        $product->update([
            'category_id' => $validated['category_id'],
            'name' => $validated['name'],
            'unit' => $validated['unit'],
            'price' => $validated['price'],
            'wholesale_min_qty' => $validated['wholesale_min_qty'],
            'wholesale_price' => $validated['wholesale_price'],
            'stock' => $validated['stock'],
            'image' => $imagePath,
            'description' => $validated['description'] ?? '',
            'is_featured' => (bool) ($validated['is_featured'] ?? false),
            'is_active' => (bool) ($validated['is_active'] ?? true),
        ]);

        return back()->with('success', 'Data produk berhasil diperbarui.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        $product->delete();

        return back()->with('success', 'Produk berhasil dihapus.');
    }

    public function addStock(Request $request, Product $product): RedirectResponse
    {
        $validated = $request->validate([
            'added_stock' => ['required', 'integer', 'min:1', 'max:10000'],
        ]);

        $product->increment('stock', (int) $validated['added_stock']);

        return back()->with('success', "Stok {$product->name} berhasil ditambah +{$validated['added_stock']} (Total: {$product->fresh()->stock}).");
    }
}
