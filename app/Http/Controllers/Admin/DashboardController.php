<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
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

        return Inertia::render('Admin/Dashboard', [
            'stats' => $stats,
            'lowStockProducts' => $lowStockProducts,
            'recentOrders' => $recentOrders,
        ]);
    }
}
