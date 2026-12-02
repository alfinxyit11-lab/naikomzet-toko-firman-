<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\OrderItem;
use App\Models\Product;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class AnalysisController extends Controller
{
    public function index(Request $request): Response
    {
        $period = $request->query('period', 'monthly');

        [$from, $to] = match ($period) {
            'daily' => [Carbon::today()->startOfDay(), Carbon::today()->endOfDay()],
            'weekly' => [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()],
            'yearly' => [Carbon::now()->startOfYear(), Carbon::now()->endOfYear()],
            default => [Carbon::now()->startOfMonth(), Carbon::now()->endOfMonth()],
        };

        $items = OrderItem::query()
            ->whereHas('order', function ($q) use ($from, $to) {
                $q->where('status', 'completed')
                    ->whereBetween('created_at', [$from, $to]);
            })
            ->get();

        $soldMap = $items->groupBy('product_id');

        $products = Product::with('category')
            ->where('is_active', true)
            ->get()
            ->map(function ($p) use ($soldMap) {
                $rows = $soldMap->get($p->id, collect());
                $qty = (int) $rows->sum('quantity');
                $revenue = (int) $rows->sum('subtotal');
                $cost = (int) $rows->sum(fn ($r) => ($r->cost_price ?: $p->cost_price) * $r->quantity);
                $profit = $revenue - $cost;

                return [
                    'id' => $p->id,
                    'name' => $p->name,
                    'category' => $p->category?->name ?? '-',
                    'unit' => $p->unit,
                    'image' => $p->image,
                    'stock' => $p->stock,
                    'qty_sold' => $qty,
                    'total_revenue' => $revenue,
                    'total_cost' => $cost,
                    'total_profit' => $profit,
                ];
            });

        return Inertia::render('Admin/Analysis', [
            'period' => $period,
            'dateRange' => [
                'from' => $from->format('d M Y'),
                'to' => $to->format('d M Y'),
            ],
            'mostSold' => $products->sortByDesc('qty_sold')->values()->take(10),
            'leastSold' => $products->sortBy('qty_sold')->values()->take(10),
            'highestRevenue' => $products->sortByDesc('total_revenue')->values()->take(5),
            'highestProfit' => $products->sortByDesc('total_profit')->values()->take(5),
            'allProducts' => $products->sortByDesc('qty_sold')->values(),
        ]);
    }
}
