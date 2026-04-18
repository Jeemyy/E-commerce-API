<?php

namespace App\Services;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;

class DashboardService
{
    public function stats(): array
    {
        $totalRevenue = Order::where('status', '!=', OrderStatus::Cancelled->value)->sum('total');
        $paidRevenue  = Order::whereHas('payment', fn ($q) => $q->where('status', PaymentStatus::Succeeded->value))->sum('total');

        return [
            'totals' => [
                'users'    => User::count(),
                'products' => Product::count(),
                'orders'   => Order::count(),
                'revenue'  => (float) $totalRevenue,
                'paid_revenue' => (float) $paidRevenue,
            ],
            'orders_by_status' => Order::selectRaw('status, COUNT(*) as count')
                ->groupBy('status')
                ->pluck('count', 'status'),
            'recent_orders' => Order::with('user:id,name,email')
                ->latest()->limit(10)->get(),
            'top_products' => Product::orderByDesc('reviews_count')->limit(5)->get(['id','name','price','rating']),
        ];
    }
}
