<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Purchase;
use App\Models\PurchaseItem;
use App\Models\StockMovement;
use App\Models\Supplier;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;

class PurchaseController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Admin/Purchases', [
            'purchases' => Purchase::with(['supplier', 'items', 'user'])->latest()->get(),
            'suppliers' => Supplier::orderBy('name')->get(),
            'products' => Product::where('is_active', true)->orderBy('name')->get(['id', 'name', 'unit', 'cost_price', 'stock']),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'supplier_id' => ['required', 'exists:suppliers,id'],
            'purchase_date' => ['required', 'date'],
            'payment_status' => ['required', 'in:paid,unpaid'],
            'confirm_received' => ['boolean'],
            'notes' => ['nullable', 'string', 'max:500'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'integer', 'exists:products,id'],
            'items.*.quantity' => ['required', 'integer', 'min:1', 'max:10000'],
            'items.*.buy_price' => ['required', 'integer', 'min:0'],
        ]);

        $user = $request->user();
        $receiveNow = (bool) ($validated['confirm_received'] ?? false);

        DB::transaction(function () use ($validated, $user, $receiveNow) {
            $prefix = 'PO-' . now()->format('Ymd') . '-';
            $seq = Purchase::where('purchase_code', 'like', $prefix . '%')->count() + 1;
            $code = $prefix . str_pad((string) $seq, 3, '0', STR_PAD_LEFT);

            $purchase = Purchase::create([
                'purchase_code' => $code,
                'supplier_id' => $validated['supplier_id'],
                'user_id' => $user?->id,
                'purchase_date' => $validated['purchase_date'],
                'payment_status' => $validated['payment_status'],
                'status' => $receiveNow ? 'received' : 'draft',
                'total_amount' => 0,
                'notes' => $validated['notes'] ?? null,
            ]);

            $total = 0;

            foreach ($validated['items'] as $row) {
                $product = Product::lockForUpdate()->findOrFail($row['product_id']);
                $qty = (int) $row['quantity'];
                $buyPrice = (int) $row['buy_price'];
                $subtotal = $qty * $buyPrice;
                $total += $subtotal;

                PurchaseItem::create([
                    'purchase_id' => $purchase->id,
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'unit' => $product->unit,
                    'quantity' => $qty,
                    'buy_price' => $buyPrice,
                    'subtotal' => $subtotal,
                ]);

                if ($receiveNow) {
                    $before = $product->stock;
                    $product->increment('stock', $qty);
                    $product->update(['cost_price' => $buyPrice]);

                    StockMovement::create([
                        'product_id' => $product->id,
                        'user_id' => $user?->id,
                        'type' => 'in',
                        'quantity' => $qty,
                        'before_stock' => $before,
                        'after_stock' => $before + $qty,
                        'reference_type' => 'purchase',
                        'reference_code' => $code,
                        'note' => "Pembelian barang masuk ({$code})",
                    ]);
                }
            }

            $purchase->update(['total_amount' => $total]);
        });

        return back()->with('success', $receiveNow
            ? 'Pembelian berhasil disimpan dan stok produk otomatis bertambah.'
            : 'Draft pembelian berhasil disimpan.');
    }

    public function receive(Request $request, Purchase $purchase): RedirectResponse
    {
        if ($purchase->status === 'received') {
            return back()->with('error', 'Pembelian ini sudah dikonfirmasi sebagai barang masuk.');
        }

        $user = $request->user();

        DB::transaction(function () use ($purchase, $user) {
            $purchase->load('items');
            foreach ($purchase->items as $item) {
                if ($item->product_id) {
                    $product = Product::lockForUpdate()->find($item->product_id);
                    if ($product) {
                        $before = $product->stock;
                        $product->increment('stock', $item->quantity);
                        $product->update(['cost_price' => $item->buy_price]);

                        StockMovement::create([
                            'product_id' => $product->id,
                            'user_id' => $user?->id,
                            'type' => 'in',
                            'quantity' => $item->quantity,
                            'before_stock' => $before,
                            'after_stock' => $before + $item->quantity,
                            'reference_type' => 'purchase',
                            'reference_code' => $purchase->purchase_code,
                            'note' => "Konfirmasi barang masuk ({$purchase->purchase_code})",
                        ]);
                    }
                }
            }

            $purchase->update(['status' => 'received']);
        });

        return back()->with('success', "Barang masuk {$purchase->purchase_code} dikonfirmasi! Stok produk diperbarui.");
    }

    public function togglePayment(Purchase $purchase): RedirectResponse
    {
        $purchase->update([
            'payment_status' => $purchase->payment_status === 'paid' ? 'unpaid' : 'paid',
        ]);

        return back()->with('success', "Status pembayaran {$purchase->purchase_code} diperbarui.");
    }
}
