<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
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
            'stockMovements' => StockMovement::with(['product', 'user'])
                ->latest()
                ->limit(40)
                ->get(),
        ]);
    }

    public function stockAlerts(): Response
    {
        $outOfStock = Product::with('category')
            ->where('is_active', true)
            ->where('stock', '<=', 0)
            ->orderBy('name')
            ->get();

        $lowStock = Product::with('category')
            ->where('is_active', true)
            ->where('stock', '>', 0)
            ->whereColumn('stock', '<=', 'min_stock')
            ->orderBy('stock')
            ->get();

        return Inertia::render('Admin/StockAlerts', [
            'outOfStock' => $outOfStock,
            'lowStock' => $lowStock,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:160'],
            'sku' => ['nullable', 'string', 'max:60', 'unique:products,sku'],
            'barcode' => ['nullable', 'string', 'max:80'],
            'unit' => ['required', 'string', 'max:80'],
            'cost_price' => ['required', 'integer', 'min:0'],
            'price' => ['required', 'integer', 'min:0'],
            'wholesale_min_qty' => ['required', 'integer', 'min:1'],
            'wholesale_price' => ['required', 'integer', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
            'min_stock' => ['required', 'integer', 'min:0'],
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

        $sku = $validated['sku'] ?: ('TF-' . strtoupper(Str::random(5)));

        DB::transaction(function () use ($validated, $slug, $sku, $imagePath, $request) {
            $product = Product::create([
                'category_id' => $validated['category_id'],
                'name' => $validated['name'],
                'slug' => $slug,
                'sku' => $sku,
                'barcode' => $validated['barcode'] ?: null,
                'unit' => $validated['unit'],
                'cost_price' => $validated['cost_price'],
                'price' => $validated['price'],
                'wholesale_min_qty' => $validated['wholesale_min_qty'],
                'wholesale_price' => $validated['wholesale_price'],
                'stock' => $validated['stock'],
                'min_stock' => $validated['min_stock'],
                'image' => $imagePath,
                'description' => $validated['description'] ?? '',
                'is_featured' => (bool) ($validated['is_featured'] ?? false),
                'is_active' => (bool) ($validated['is_active'] ?? true),
            ]);

            if ($product->stock > 0) {
                StockMovement::create([
                    'product_id' => $product->id,
                    'user_id' => $request->user()?->id,
                    'type' => 'in',
                    'quantity' => $product->stock,
                    'before_stock' => 0,
                    'after_stock' => $product->stock,
                    'reference_type' => 'manual',
                    'note' => 'Stok awal produk baru',
                ]);
            }
        });

        return back()->with('success', 'Produk berhasil ditambahkan.');
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:160'],
            'sku' => ['nullable', 'string', 'max:60', 'unique:products,sku,' . $product->id],
            'barcode' => ['nullable', 'string', 'max:80'],
            'unit' => ['required', 'string', 'max:80'],
            'cost_price' => ['required', 'integer', 'min:0'],
            'price' => ['required', 'integer', 'min:0'],
            'wholesale_min_qty' => ['required', 'integer', 'min:1'],
            'wholesale_price' => ['required', 'integer', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
            'min_stock' => ['required', 'integer', 'min:0'],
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

        $oldStock = $product->stock;
        $newStock = (int) $validated['stock'];

        DB::transaction(function () use ($product, $validated, $imagePath, $oldStock, $newStock, $request) {
            $product->update([
                'category_id' => $validated['category_id'],
                'name' => $validated['name'],
                'sku' => $validated['sku'] ?: $product->sku,
                'barcode' => $validated['barcode'] ?: null,
                'unit' => $validated['unit'],
                'cost_price' => $validated['cost_price'],
                'price' => $validated['price'],
                'wholesale_min_qty' => $validated['wholesale_min_qty'],
                'wholesale_price' => $validated['wholesale_price'],
                'stock' => $newStock,
                'min_stock' => $validated['min_stock'],
                'image' => $imagePath,
                'description' => $validated['description'] ?? '',
                'is_featured' => (bool) ($validated['is_featured'] ?? false),
                'is_active' => (bool) ($validated['is_active'] ?? true),
            ]);

            if ($oldStock !== $newStock) {
                StockMovement::create([
                    'product_id' => $product->id,
                    'user_id' => $request->user()?->id,
                    'type' => 'adjustment',
                    'quantity' => abs($newStock - $oldStock),
                    'before_stock' => $oldStock,
                    'after_stock' => $newStock,
                    'reference_type' => 'manual',
                    'note' => 'Penyesuaian stok melalui edit produk',
                ]);
            }
        });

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
            'type' => ['nullable', 'in:in,out,adjustment,damaged'],
            'added_stock' => ['required', 'integer', 'min:1', 'max:10000'],
            'note' => ['nullable', 'string', 'max:255'],
        ]);

        $type = $validated['type'] ?? 'in';
        $qty = (int) $validated['added_stock'];

        DB::transaction(function () use ($product, $type, $qty, $validated, $request) {
            $locked = Product::lockForUpdate()->findOrFail($product->id);
            $before = $locked->stock;

            if (in_array($type, ['out', 'damaged'], true)) {
                if ($before < $qty) {
                    abort(422, "Stok {$locked->name} tidak mencukupi (tersisa {$before}).");
                }
                $locked->decrement('stock', $qty);
                $after = $before - $qty;
            } elseif ($type === 'adjustment') {
                $locked->update(['stock' => $qty]);
                $after = $qty;
            } else {
                $locked->increment('stock', $qty);
                $after = $before + $qty;
            }

            StockMovement::create([
                'product_id' => $locked->id,
                'user_id' => $request->user()?->id,
                'type' => $type,
                'quantity' => $qty,
                'before_stock' => $before,
                'after_stock' => $after,
                'reference_type' => 'manual',
                'note' => $validated['note'] ?: match ($type) {
                    'in' => 'Barang masuk manual',
                    'out' => 'Barang keluar manual',
                    'damaged' => 'Barang rusak / kedaluwarsa',
                    default => 'Penyesuaian stok',
                },
            ]);
        });

        return back()->with('success', "Riwayat stok {$product->name} berhasil dicatat (Stok kini: {$product->fresh()->stock}).");
    }
}
