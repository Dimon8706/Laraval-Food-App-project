<?php

namespace App\Http\Controllers\Orders;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function my(Request $request): View
    {
        $orders = Order::query()
            ->with('food')
            ->where('user_id', (int) $request->user()->id)
            ->latest()
            ->get();

        $groupedOrders = $orders->groupBy(
            fn (Order $order): string => $order->batch_id ?: 'single-' . $order->id
        );

        return view('orders.my', [
            'groupedOrders' => $groupedOrders,
        ]);
    }

    public function index(): View
    {
        $orders = Order::query()
            ->with(['food', 'user'])
            ->latest()
            ->paginate(20);

        return view('orders.index', [
            'orders' => $orders,
            'statuses' => Order::statuses(),
        ]);
    }

    public function updateStatus(Request $request, Order $order): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(Order::statuses())],
        ]);

        $order->update([
            'status' => $validated['status'],
        ]);

        return back()->with('success', 'Order status updated.');
    }
}
