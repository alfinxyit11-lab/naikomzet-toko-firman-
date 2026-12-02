<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CashTransaction;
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
        $totalCost = (int) $orders->sum(
            fn ($o) => $o->items->sum(fn ($i) => $i->cost_price * $i->quantity)
        );
        $grossProfit = $totalRevenue - $totalCost;

        $operationalExpense = (int) CashTransaction::where('type', 'expense')
            ->whereBetween('created_at', [$from, $to])
            ->sum('amount');

        $netProfit = $grossProfit - $operationalExpense;

        $totalOrders = $orders->count();
        $totalItemsSold = (int) $orders->sum(fn ($o) => $o->items->sum('quantity'));
        $avgOrderValue = $totalOrders > 0 ? (int) round($totalRevenue / $totalOrders) : 0;

        $topProducts = $orders
            ->flatMap(fn ($o) => $o->items)
            ->groupBy('product_name')
            ->map(function ($group, $name) {
                $rev = (int) $group->sum('subtotal');
                $cost = (int) $group->sum(fn ($i) => $i->cost_price * $i->quantity);
                return [
                    'product_name' => $name,
                    'unit' => $group->first()->unit ?? '-',
                    'total_qty' => (int) $group->sum('quantity'),
                    'total_revenue' => $rev,
                    'total_profit' => $rev - $cost,
                ];
            })
            ->sortByDesc('total_revenue')
            ->values()
            ->take(10);

        // Grafik harian dalam rentang tanggal
        $chartSeries = $orders
            ->groupBy(fn ($o) => Carbon::parse($o->created_at)->format('d M'))
            ->map(fn ($grp, $label) => [
                'label' => $label,
                'revenue' => (int) $grp->sum('total_amount'),
                'profit' => (int) $grp->sum('total_amount') - (int) $grp->sum(fn ($o) => $o->items->sum(fn ($i) => $i->cost_price * $i->quantity)),
            ])
            ->values();

        return Inertia::render('Admin/Reports', [
            'filters' => [
                'period' => $period,
                'start_date' => $from->format('Y-m-d'),
                'end_date' => $to->format('Y-m-d'),
            ],
            'summary' => [
                'total_revenue' => $totalRevenue,
                'total_cost' => $totalCost,
                'gross_profit' => $grossProfit,
                'operational_expense' => $operationalExpense,
                'net_profit' => $netProfit,
                'total_orders' => $totalOrders,
                'total_items_sold' => $totalItemsSold,
                'avg_order_value' => $avgOrderValue,
            ],
            'chartSeries' => $chartSeries,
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

        $filename = 'laporan-naikomzet-' . $from->format('Ymd') . '-' . $to->format('Ymd') . '.csv';

        return response()->streamDownload(function () use ($orders) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['Kode Transaksi', 'Tanggal', 'Pelanggan', 'Metode Bayar', 'Status', 'Jumlah Item', 'Omzet (Rp)', 'Modal (Rp)', 'Keuntungan Kotor (Rp)']);

            foreach ($orders as $order) {
                $cost = $order->items->sum(fn ($i) => $i->cost_price * $i->quantity);
                fputcsv($handle, [
                    $order->order_code,
                    $order->created_at->format('Y-m-d H:i'),
                    $order->customer_name,
                    strtoupper($order->payment_method ?? 'cash'),
                    $order->status,
                    $order->items->sum('quantity'),
                    $order->total_amount,
                    $cost,
                    $order->total_amount - $cost,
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
