<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\StockMovement;
use App\Services\ReceiptPdfService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response as HttpResponse;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;

class OrderController extends Controller
{
    public function index(Request $request): Response
    {
        $search = trim((string) $request->query('search', ''));
        $status = trim((string) $request->query('status', ''));
        $startDate = $request->query('start_date');
        $endDate = $request->query('end_date');

        $query = Order::with(['items', 'user', 'customer'])->latest();

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('order_code', 'like', "%{$search}%")
                    ->orWhere('customer_name', 'like', "%{$search}%");
            });
        }

        if ($status !== '' && $status !== 'all') {
            $query->where('status', $status);
        }

        if ($startDate) {
            $query->whereDate('created_at', '>=', $startDate);
        }
        if ($endDate) {
            $query->whereDate('created_at', '<=', $endDate);
        }

        return Inertia::render('Admin/Orders', [
            'orders' => $query->limit(150)->get(),
            'filters' => [
                'search' => $search,
                'status' => $status ?: 'all',
                'start_date' => $startDate,
                'end_date' => $endDate,
            ],
        ]);
    }

    public function updateStatus(Request $request, Order $order): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:pending,confirmed,completed,cancelled'],
        ]);

        $newStatus = $validated['status'];
        $oldStatus = $order->status;

        if ($oldStatus === $newStatus) {
            return back();
        }

        DB::transaction(function () use ($order, $oldStatus, $newStatus, $request) {
            // Kembalikan stok jika transaksi dibatalkan dari status aktif
            if ($oldStatus !== 'cancelled' && $newStatus === 'cancelled') {
                $order->load('items');
                foreach ($order->items as $item) {
                    if ($item->product_id) {
                        $product = Product::lockForUpdate()->find($item->product_id);
                        if ($product) {
                            $before = $product->stock;
                            $product->increment('stock', $item->quantity);
                            StockMovement::create([
                                'product_id' => $product->id,
                                'user_id' => $request->user()?->id,
                                'type' => 'in',
                                'quantity' => $item->quantity,
                                'before_stock' => $before,
                                'after_stock' => $before + $item->quantity,
                                'reference_type' => 'sale_cancelled',
                                'reference_code' => $order->order_code,
                                'note' => "Pengembalian stok transaksi dibatalkan ({$order->order_code})",
                            ]);
                        }
                    }
                }
            }

            $order->update(['status' => $newStatus]);
        });

        return back()->with('success', "Status transaksi {$order->order_code} diperbarui menjadi {$newStatus}.");
    }

    public function downloadReceiptPdf(Order $order, ReceiptPdfService $pdfService): HttpResponse
    {
        $pdfBinary = $pdfService->generate($order);

        return response($pdfBinary, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="struk-' . $order->order_code . '.pdf"',
        ]);
    }
}
