<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;

class OrderController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'customer_name' => ['required', 'string', 'max:120'],
            'customer_phone' => ['required', 'string', 'max:30'],
            'delivery_method' => ['required', 'in:pickup,delivery'],
            'customer_address' => ['nullable', 'string', 'max:500'],
            'notes' => ['nullable', 'string', 'max:500'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'integer', 'exists:products,id'],
            'items.*.quantity' => ['required', 'integer', 'min:1', 'max:1000'],
        ]);

        $order = DB::transaction(function () use ($validated) {
            $todayPrefix = 'TF-' . now()->format('Ymd') . '-';
            $countToday = Order::where('order_code', 'like', $todayPrefix . '%')->count() + 1;
            $orderCode = $todayPrefix . str_pad((string) $countToday, 3, '0', STR_PAD_LEFT);

            $order = Order::create([
                'order_code' => $orderCode,
                'customer_name' => $validated['customer_name'],
                'customer_phone' => $validated['customer_phone'],
                'customer_address' => $validated['delivery_method'] === 'pickup'
                    ? 'Ambil langsung di Toko Firman'
                    : ($validated['customer_address'] ?: '-'),
                'delivery_method' => $validated['delivery_method'],
                'notes' => $validated['notes'] ?? null,
                'status' => 'pending',
                'total_amount' => 0,
            ]);

            $total = 0;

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
            }

            $order->update(['total_amount' => $total]);

            return $order;
        });

        return back()
            ->with('success', "Pesanan {$order->order_code} berhasil dibuat! Silakan konfirmasi via WhatsApp atau lacak statusnya.")
            ->with('orderCode', $order->order_code);
    }

    public function track(Request $request): Response
    {
        $query = trim((string) $request->query('q', ''));
        $orders = collect();

        if ($query !== '') {
            $orders = Order::query()
                ->with('items')
                ->where('order_code', 'like', "%{$query}%")
                ->orWhere('customer_phone', 'like', "%{$query}%")
                ->latest()
                ->limit(10)
                ->get();
        }

        return Inertia::render('TrackOrder', [
            'query' => $query,
            'orders' => $orders,
        ]);
    }
}
