<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;

class PosController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Admin/Pos', [
            'products' => Product::with('category')
                ->where('is_active', true)
                ->orderBy('name')
                ->get(),
            'categories' => Category::orderBy('sort_order')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'customer_name' => ['nullable', 'string', 'max:120'],
            'customer_phone' => ['nullable', 'string', 'max:30'],
            'payment_received' => ['required', 'integer', 'min:0'],
            'notes' => ['nullable', 'string', 'max:500'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'integer', 'exists:products,id'],
            'items.*.quantity' => ['required', 'integer', 'min:1', 'max:1000'],
        ]);

        $result = DB::transaction(function () use ($validated) {
            $todayPrefix = 'POS-' . now()->format('Ymd') . '-';
            $countToday = Order::where('order_code', 'like', $todayPrefix . '%')->count() + 1;
            $orderCode = $todayPrefix . str_pad((string) $countToday, 3, '0', STR_PAD_LEFT);

            $order = Order::create([
                'order_code' => $orderCode,
                'customer_name' => $validated['customer_name'] ?: 'Pelanggan Langsung (Kasir)',
                'customer_phone' => $validated['customer_phone'] ?: '-',
                'customer_address' => 'Transaksi Langsung di Kasir Toko Firman',
                'delivery_method' => 'pickup',
                'notes' => $validated['notes'] ?? null,
                'status' => 'completed',
                'total_amount' => 0,
            ]);

            $total = 0;
            $receiptItems = [];

            foreach ($validated['items'] as $row) {
                $product = Product::lockForUpdate()->findOrFail($row['product_id']);
                $qty = (int) $row['quantity'];

                if ($product->stock < $qty) {
                    abort(422, "Stok {$product->name} tersisa {$product->stock}.");
                }

                $unitPrice = $qty >= $product->wholesale_min_qty
                    ? $product->wholesale_price
                    : $product->price;

                $subtotal = $unitPrice * $qty;
                $total += $subtotal;

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'unit' => $product->unit,
                    'quantity' => $qty,
                    'unit_price' => $unitPrice,
                    'subtotal' => $subtotal,
                ]);

                $product->decrement('stock', $qty);

                $receiptItems[] = [
                    'name' => $product->name,
                    'unit' => $product->unit,
                    'quantity' => $qty,
                    'unit_price' => $unitPrice,
                    'subtotal' => $subtotal,
                ];
            }

            if ((int) $validated['payment_received'] < $total) {
                abort(422, 'Uang yang diterima kurang dari total belanja.');
            }

            $order->update(['total_amount' => $total]);

            return [
                'order_code' => $order->order_code,
                'customer_name' => $order->customer_name,
                'created_at' => $order->created_at->format('d/m/Y H:i'),
                'total' => $total,
                'payment_received' => (int) $validated['payment_received'],
                'change' => (int) $validated['payment_received'] - $total,
                'items' => $receiptItems,
            ];
        });

        return back()
            ->with('success', "Transaksi kasir {$result['order_code']} berhasil disimpan!")
            ->with('posReceipt', $result);
    }
}
