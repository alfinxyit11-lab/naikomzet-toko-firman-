<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CashDrawer;
use App\Models\CashTransaction;
use App\Models\Category;
use App\Models\Customer;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\StockMovement;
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
            'customers' => Customer::orderBy('name')->get(['id', 'name', 'phone']),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'customer_id' => ['nullable', 'integer', 'exists:customers,id'],
            'customer_name' => ['nullable', 'string', 'max:120'],
            'customer_phone' => ['nullable', 'string', 'max:30'],
            'discount_amount' => ['nullable', 'integer', 'min:0'],
            'payment_method' => ['required', 'in:cash,transfer,qris'],
            'payment_received' => ['required', 'integer', 'min:0'],
            'notes' => ['nullable', 'string', 'max:500'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'integer', 'exists:products,id'],
            'items.*.quantity' => ['required', 'integer', 'min:1', 'max:1000'],
        ]);

        $user = $request->user();

        $result = DB::transaction(function () use ($validated, $user) {
            $todayPrefix = 'TRX-' . now()->format('Ymd') . '-';
            $countToday = Order::where('order_code', 'like', $todayPrefix . '%')->count() + 1;
            $orderCode = $todayPrefix . str_pad((string) $countToday, 3, '0', STR_PAD_LEFT);

            $customer = ! empty($validated['customer_id'])
                ? Customer::find($validated['customer_id'])
                : null;

            $customerName = $customer?->name
                ?: ($validated['customer_name'] ?: 'Pelanggan Umum');

            $order = Order::create([
                'order_code' => $orderCode,
                'customer_id' => $customer?->id,
                'user_id' => $user?->id,
                'customer_name' => $customerName,
                'customer_phone' => $customer?->phone ?: ($validated['customer_phone'] ?: '-'),
                'customer_address' => 'Transaksi Kasir Toko Firman',
                'delivery_method' => 'pickup',
                'notes' => $validated['notes'] ?? null,
                'status' => 'completed',
                'subtotal_amount' => 0,
                'discount_amount' => (int) ($validated['discount_amount'] ?? 0),
                'total_amount' => 0,
                'payment_method' => $validated['payment_method'],
                'payment_received' => (int) $validated['payment_received'],
                'change_amount' => 0,
            ]);

            $subtotalAll = 0;
            $receiptItems = [];

            foreach ($validated['items'] as $row) {
                $product = Product::lockForUpdate()->findOrFail($row['product_id']);
                $qty = (int) $row['quantity'];

                if ($product->stock < $qty) {
                    abort(422, "Stok {$product->name} hanya tersisa {$product->stock}.");
                }

                $unitPrice = $qty >= $product->wholesale_min_qty
                    ? $product->wholesale_price
                    : $product->price;

                $subtotal = $unitPrice * $qty;
                $subtotalAll += $subtotal;

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'unit' => $product->unit,
                    'quantity' => $qty,
                    'unit_price' => $unitPrice,
                    'cost_price' => $product->cost_price,
                    'subtotal' => $subtotal,
                ]);

                $beforeStock = $product->stock;
                $product->decrement('stock', $qty);
                $afterStock = $beforeStock - $qty;

                StockMovement::create([
                    'product_id' => $product->id,
                    'user_id' => $user?->id,
                    'type' => 'out',
                    'quantity' => $qty,
                    'before_stock' => $beforeStock,
                    'after_stock' => $afterStock,
                    'reference_type' => 'sale',
                    'reference_code' => $orderCode,
                    'note' => 'Penjualan kasir ' . $orderCode,
                ]);

                $receiptItems[] = [
                    'name' => $product->name,
                    'unit' => $product->unit,
                    'quantity' => $qty,
                    'unit_price' => $unitPrice,
                    'subtotal' => $subtotal,
                ];
            }

            $discount = min($subtotalAll, (int) ($validated['discount_amount'] ?? 0));
            $total = max(0, $subtotalAll - $discount);
            $paymentMethod = $validated['payment_method'];
            $received = $paymentMethod === 'cash'
                ? (int) $validated['payment_received']
                : $total;

            if ($paymentMethod === 'cash' && $received < $total) {
                abort(422, 'Uang tunai yang diterima kurang dari total pembayaran.');
            }

            $change = $paymentMethod === 'cash' ? max(0, $received - $total) : 0;

            $order->update([
                'subtotal_amount' => $subtotalAll,
                'discount_amount' => $discount,
                'total_amount' => $total,
                'payment_received' => $received,
                'change_amount' => $change,
            ]);

            // Integrasi Kas Harian (pisahkan tunai vs transfer/qris)
            $drawer = CashDrawer::firstOrCreate(
                ['date' => now()->toDateString()],
                ['user_id' => $user?->id, 'opening_balance' => 0, 'status' => 'open']
            );

            CashTransaction::create([
                'cash_drawer_id' => $drawer->id,
                'user_id' => $user?->id,
                'type' => 'income',
                'category' => 'Penjualan Kasir',
                'payment_method' => $paymentMethod,
                'amount' => $total,
                'description' => "Penjualan {$orderCode} ({$customerName})",
                'reference_code' => $orderCode,
            ]);

            return [
                'id' => $order->id,
                'order_code' => $order->order_code,
                'customer_name' => $order->customer_name,
                'kasir_name' => $user?->name ?? 'Kasir',
                'created_at' => $order->created_at->format('d/m/Y H:i'),
                'subtotal' => $subtotalAll,
                'discount' => $discount,
                'total' => $total,
                'payment_method' => $paymentMethod,
                'payment_received' => $received,
                'change' => $change,
                'items' => $receiptItems,
            ];
        });

        return back()
            ->with('success', "Transaksi {$result['order_code']} berhasil disimpan!")
            ->with('posReceipt', $result);
    }
}
