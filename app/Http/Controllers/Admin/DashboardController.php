<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use Carbon\Carbon;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function index(): Response
    {
        $stats = [
            'total_products' => Product::count(),
            'active_products' => Product::where('is_active', true)->count(),
            'total_categories' => Category::count(),
            'pending_orders' => Order::whereIn('status', ['pending', 'confirmed'])->count(),
            'total_orders' => Order::count(),
            'total_revenue' => (int) Order::where('status', '!=', 'cancelled')->sum('total_amount'),
        ];

        $lowStockProducts = Product::with('category')
            ->where('stock', '<=', 20)
            ->orderBy('stock')
            ->limit(5)
            ->get();

        $recentOrders = Order::with('items')
            ->latest()
            ->limit(5)
            ->get();

        $orders = Order::where('status', '!=', 'cancelled')
            ->get(['total_amount', 'created_at']);

        return Inertia::render('Admin/Dashboard', [
            'stats' => $stats,
            'lowStockProducts' => $lowStockProducts,
            'recentOrders' => $recentOrders,
            'revenueCharts' => [
                'daily' => $this->buildDailySeries($orders),
                'weekly' => $this->buildWeeklySeries($orders),
                'monthly' => $this->buildMonthlySeries($orders),
                'yearly' => $this->buildYearlySeries($orders),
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
            $filtered = $orders->filter(function ($o) use ($start, $end) {
                $dt = Carbon::parse($o->created_at);
                return $dt->betweenIncluded($start, $end);
            });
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

    private function buildYearlySeries($orders): array
    {
        $series = [];
        $currentYear = (int) Carbon::now()->format('Y');
        for ($y = $currentYear - 4; $y <= $currentYear; $y++) {
            $filtered = $orders->filter(fn ($o) => (int) Carbon::parse($o->created_at)->format('Y') === $y);
            $series[] = [
                'label' => (string) $y,
                'revenue' => (int) $filtered->sum('total_amount'),
                'orders' => $filtered->count(),
            ];
        }

        return $series;
    }
}
