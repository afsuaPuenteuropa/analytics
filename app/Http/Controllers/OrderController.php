<?php

namespace App\Http\Controllers;

use App\Models\Analytic;
use App\Models\Order;
use App\Models\User;
use App\Services\AnalyticsService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;

class OrderController extends Controller
{
    public function index(Request $request): Response
    {
        /** @var User $user */
        $user = $request->user();

        return Inertia::render('orders/Index', [
            'orders' => Order::query()
                ->whereBelongsTo($user)
                ->withCount('items')
                ->latest()
                ->paginate(10),
        ]);
    }

    public function show(Request $request, Order $order, AnalyticsService $analytics): Response
    {
        /** @var User $user */
        $user = $request->user();

        abort_unless($order->user_id === $user->id, 403);

        $order->load('items.product');

        $analytics->track(Analytic::KEY_ORDER_VIEWED, [
            'status' => $order->status,
            'total' => (float) $order->total,
            'items' => $order->items->count(),
        ], null, $order);

        return Inertia::render('orders/Show', [
            'order' => $order,
        ]);
    }

    public function cancel(Request $request, Order $order, AnalyticsService $analytics): RedirectResponse
    {
        /** @var User $user */
        $user = $request->user();

        abort_unless($order->user_id === $user->id, 403);

        if (! $order->canBeCancelled()) {
            Inertia::flash('toast', ['type' => 'error', 'message' => 'Este pedido ya no se puede cancelar.']);

            return back();
        }

        DB::transaction(function () use ($order): void {
            $order->load('items.product');

            foreach ($order->items as $item) {
                $item->product?->increment('stock', $item->quantity);
            }

            $order->update(['status' => Order::STATUS_CANCELLED]);
        });

        $analytics->track(Analytic::KEY_ORDER_CANCELLED, [
            'total' => (float) $order->total,
        ], null, $order);

        Inertia::flash('toast', ['type' => 'success', 'message' => "Pedido {$order->number} cancelado."]);

        return back();
    }
}
