<?php

namespace App\Http\Middleware;

use App\Models\Product;
use App\Models\StoreSetting;
use Illuminate\Http\Request;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    protected $rootView = 'app';

    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    public function share(Request $request): array
    {
        return [
            ...parent::share($request),
            'auth' => [
                'user' => $request->user() ? [
                    'id' => $request->user()->id,
                    'name' => $request->user()->name,
                    'email' => $request->user()->email,
                    'role' => $request->user()->role ?? 'admin',
                ] : null,
            ],
            'store' => fn () => StoreSetting::getAllMap(),
            'stockAlerts' => fn () => $request->user() ? [
                'low_count' => Product::where('is_active', true)->where('stock', '>', 0)->whereColumn('stock', '<=', 'min_stock')->count(),
                'out_count' => Product::where('is_active', true)->where('stock', '<=', 0)->count(),
            ] : ['low_count' => 0, 'out_count' => 0],
            'flash' => [
                'success' => fn () => $request->session()->get('success'),
                'error' => fn () => $request->session()->get('error'),
                'orderCode' => fn () => $request->session()->get('orderCode'),
                'posReceipt' => fn () => $request->session()->get('posReceipt'),
            ],
        ];
    }
}
