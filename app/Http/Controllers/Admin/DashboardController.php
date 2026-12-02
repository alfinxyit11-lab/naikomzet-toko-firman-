<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\StockMovement;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function index(Request $request): Response
    {
        $period = $request->query('period', 'today');

        $todayOrders = Order::with('items')
            ->where('status', '!=', 'cancelled')
            ->whereDate('created_at', Carbon::today())
            ->get();

        $todayRevenue = (int) $todayOrders->sum('total_amount');
        $todayCost = (int) $todayOrders->sum(
            fn ($o) => $o->items->sum(fn ($i) => $i->cost_price * $i->quantity)
        );
        $todayProfit = $todayRevenue - $todayCost;

        $allOrders = Order::with('items')
            ->where('status', '!=', 'cancelled')
            ->get();

        $stats = [
            'today_revenue' => $todayRevenue,
            'today_profit' => $todayProfit,
            'today_orders' => $todayOrders->count(),
            'total_products' => Product::count(),
            'active_products' => Product::where('is_active', true)->count(),
            'total_orders' => $allOrders->count(),
            'total_revenue' => (int) $allOrders->sum('total_amount'),
            'low_stock_count' => Product::where('is_active', true)->where('stock', '>', 0)->whereColumn('stock', '<=', 'min_stock')->count(),
            'out_of_stock_count' => Product::where('is_active', true)->where('stock', '<=', 0)->count(),
        ];

        $lowStockProducts = Product::with('category')
            ->where('is_active', true)
            ->where('stock', '>', 0)
            ->whereColumn('stock', '<=', 'min_stock')
            ->orderBy('stock')
            ->limit(6)
            ->get();

        $outOfStockProducts = Product::with('category')
            ->where('is_active', true)
            ->where('stock', '<=', 0)
            ->orderBy('name')
            ->limit(6)
            ->get();

        $topProducts = OrderItem::query()
            ->whereHas('order', fn ($q) => $q->where('status', '!=', 'cancelled'))
            ->selectRaw('product_name, unit, SUM(quantity) as total_qty, SUM(subtotal) as total_revenue')
            ->groupBy('product_name', 'unit')
            ->orderByDesc('total_qty')
            ->limit(5)
            ->get();

        $recentOrders = Order::with('items')
            ->latest()
            ->limit(6)
            ->get();

        $recentStockMovements = StockMovement::with(['product', 'user'])
            ->latest()
            ->limit(6)
            ->get();

        return Inertia::render('Admin/Dashboard', [
            'period' => $period,
            'stats' => $stats,
            'lowStockProducts' => $lowStockProducts,
            'outOfStockProducts' => $outOfStockProducts,
            'topProducts' => $topProducts,
            'recentOrders' => $recentOrders,
            'recentStockMovements' => $recentStockMovements,
            'revenueCharts' => [
                'daily' => $this->buildDailySeries($allOrders),
                'weekly' => $this->buildWeeklySeries($allOrders),
                'monthly' => $this->buildMonthlySeries($allOrders),
            ],
        ]);
    }

    private function buildDailySeries($orders): array
    {
        $series = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $key = $date->format('Y-m-d');
            $filtered = $orders->filter(fn ($o) => Carbon::parse($o->created_at)->format('Y-m-d') === $key);
            $series[] = [
                'label' => $date->translatedFormat('d M'),
                'revenue' => (int) $filtered->sum('total_amount'),
                'orders' => $filtered->count(),
            ];
        }

        return $series;
    }

    private function buildWeeklySeries($orders): array
    {
        $series = [];
        for ($i = 7; $i >= 0; $i--) {
            $start = Carbon::now()->startOfWeek()->subWeeks($i);
            $end = (clone $start)->endOfWeek();
            $filtered = $orders->filter(fn ($o) => Carbon::parse($o->created_at)->betweenIncluded($start, $end));
            $series[] = [
                'label' => $start->format('d/m'),
                'revenue' => (int) $filtered->sum('total_amount'),
                'orders' => $filtered->count(),
            ];
        }

        return $series;
    }

    private function buildMonthlySeries($orders): array
    {
        $series = [];
        for ($i = 11; $i >= 0; $i--) {
            $month = Carbon::now()->startOfMonth()->subMonths($i);
            $key = $month->format('Y-m');
            $filtered = $orders->filter(fn ($o) => Carbon::parse($o->created_at)->format('Y-m') === $key);
            $series[] = [
                'label' => $month->translatedFormat('M Y'),
                'revenue' => (int) $filtered->sum('total_amount'),
                'orders' => $filtered->count(),
            ];
        }

        return $series;
    }
}
