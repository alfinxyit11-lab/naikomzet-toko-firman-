<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use Inertia\Inertia;
use Inertia\Response;

class HomeController extends Controller
{
    public function index(): Response
    {
        $categories = Category::query()
            ->orderBy('sort_order')
            ->withCount(['products' => fn ($q) => $q->where('is_active', true)])
            ->get();

        $products = Product::query()
            ->with('category')
            ->where('is_active', true)
            ->orderByDesc('is_featured')
            ->orderBy('name')
            ->get();

        $liveStats = [
            'total_products' => Product::where('is_active', true)->count(),
            'total_transactions' => Order::where('status', '!=', 'cancelled')->count(),
            'total_revenue' => (int) Order::where('status', '!=', 'cancelled')->sum('total_amount'),
        ];

        return Inertia::render('Home', [
            'categories' => $categories,
            'products' => $products,
            'liveStats' => $liveStats,
        ]);
    }
}
