<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function index(Request $request): Response
    {
        $period = $request->query('period', 'monthly');
        $startDate = $request->query('start_date');
        $endDate = $request->query('end_date');

        [$from, $to] = $this->resolveDateRange($period, $startDate, $endDate);

        $orders = Order::with('items')
            ->where('status', '!=', 'cancelled')
            ->whereBetween('created_at', [$from, $to])
            ->latest()
            ->get();

        $totalRevenue = (int) $orders->sum('total_amount');
        $totalOrders = $orders->count();
        $totalItemsSold = (int) $orders->sum(fn ($o) => $o->items->sum('quantity'));
        $avgOrderValue = $totalOrders > 0 ? (int) round($totalRevenue / $totalOrders) : 0;

        $topProducts = $orders
            ->flatMap(fn ($o) => $o->items)
            ->groupBy('product_name')
            ->map(function ($group, $name) {
                return [
                    'product_name' => $name,
                    'unit' => $group->first()->unit ?? '-',
                    'total_qty' => (int) $group->sum('quantity'),
                    'total_revenue' => (int) $group->sum('subtotal'),
                ];
            })
            ->sortByDesc('total_revenue')
            ->values()
            ->take(10);

        return Inertia::render('Admin/Reports', [
            'filters' => [
                'period' => $period,
                'start_date' => $from->format('Y-m-d'),
                'end_date' => $to->format('Y-m-d'),
            ],
            'summary' => [
                'total_revenue' => $totalRevenue,
                'total_orders' => $totalOrders,
                'total_items_sold' => $totalItemsSold,
                'avg_order_value' => $avgOrderValue,
            ],
            'topProducts' => $topProducts,
            'orders' => $orders,
        ]);
    }

    public function exportCsv(Request $request): StreamedResponse
    {
        $period = $request->query('period', 'monthly');
        $startDate = $request->query('start_date');
        $endDate = $request->query('end_date');

        [$from, $to] = $this->resolveDateRange($period, $startDate, $endDate);

        $orders = Order::with('items')
            ->where('status', '!=', 'cancelled')
            ->whereBetween('created_at', [$from, $to])
            ->latest()
            ->get();

        $filename = 'laporan-pendapatan-toko-firman-' . $from->format('Ymd') . '-' . $to->format('Ymd') . '.csv';

        return response()->streamDownload(function () use ($orders) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['Kode Pesanan', 'Tanggal', 'Pelanggan', 'Metode', 'Status', 'Jumlah Item', 'Total (Rp)']);

            foreach ($orders as $order) {
                fputcsv($handle, [
                    $order->order_code,
                    $order->created_at->format('Y-m-d H:i'),
                    $order->customer_name,
                    $order->delivery_method === 'pickup' ? 'Ambil / Kasir' : 'Antar',
                    $order->status,
                    $order->items->sum('quantity'),
                    $order->total_amount,
                ]);
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    private function resolveDateRange(string $period, ?string $startDate, ?string $endDate): array
    {
        if ($startDate && $endDate) {
            return [
                Carbon::parse($startDate)->startOfDay(),
                Carbon::parse($endDate)->endOfDay(),
            ];
        }

        return match ($period) {
            'daily' => [Carbon::today()->startOfDay(), Carbon::today()->endOfDay()],
            'weekly' => [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()],
            'yearly' => [Carbon::now()->startOfYear(), Carbon::now()->endOfYear()],
            default => [Carbon::now()->startOfMonth(), Carbon::now()->endOfMonth()],
        };
    }
}
