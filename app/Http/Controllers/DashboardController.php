<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Order;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function __invoke(Request $request): Response
    {
        $user = $request->user();

        return Inertia::render('Dashboard', [
            'stats' => [
                'orders' => Order::query()->whereBelongsTo($user)->count(),
                'spent' => round((float) Order::query()
                    ->whereBelongsTo($user)
                    ->whereNotIn('status', [Order::STATUS_CANCELLED])
                    ->sum('total'), 2),
                'cartItems' => Cart::forUser($user)->items()->sum('quantity'),
            ],
            'recentOrders' => Order::query()
                ->whereBelongsTo($user)
                ->withCount('items')
                ->latest()
                ->take(5)
                ->get(),
        ]);
    }
}
