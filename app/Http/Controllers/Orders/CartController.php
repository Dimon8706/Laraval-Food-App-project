<?php

namespace App\Http\Controllers\Orders;

use App\Http\Controllers\Controller;
use App\Models\Food;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CartController extends Controller
{
    public function index(Request $request): View
    {
        $cart = $this->readCart($request);
        $items = [];
        $total = 0;

        foreach ($cart as $foodId => $item) {
            $quantity = max(1, (int) ($item['quantity'] ?? 1));
            $price = (float) ($item['price'] ?? 0);
            $lineTotal = $quantity * $price;

            $items[] = [
                'id' => (int) $foodId,
                'name' => (string) ($item['name'] ?? 'Unknown item'),
                'quantity' => $quantity,
                'price' => $price,
                'line_total' => $lineTotal,
            ];

            $total += $lineTotal;
        }

        return view('orders.cart', [
            'items' => $items,
            'total' => $total,
        ]);
    }

    public function add(Request $request, Food $food): RedirectResponse
    {
        $quantity = max(1, (int) $request->input('quantity', 1));
        $cart = $this->readCart($request);
        $key = (string) $food->id;

        if (isset($cart[$key])) {
            $cart[$key]['quantity'] += $quantity;
        } else {
            $cart[$key] = [
                'name' => $food->name,
                'price' => (float) ($food->price ?? 0),
                'quantity' => $quantity,
            ];
        }

        $request->session()->put('cart', $cart);

        return back()->with('success', 'Item added to cart.');
    }

    public function update(Request $request, int $foodId): RedirectResponse
    {
        $cart = $this->readCart($request);
        $key = (string) $foodId;

        if (!isset($cart[$key])) {
            return back()->with('error', 'Item not found in cart.');
        }

        $quantity = (int) $request->input('quantity', 1);
        if ($quantity <= 0) {
            unset($cart[$key]);
        } else {
            $cart[$key]['quantity'] = $quantity;
        }

        $request->session()->put('cart', $cart);

        return back()->with('success', 'Cart updated.');
    }

    public function remove(Request $request, int $foodId): RedirectResponse
    {
        $cart = $this->readCart($request);
        unset($cart[(string) $foodId]);

        $request->session()->put('cart', $cart);

        return back()->with('success', 'Item removed from cart.');
    }

    public function clear(Request $request): RedirectResponse
    {
        $request->session()->forget('cart');

        return back()->with('success', 'Cart cleared.');
    }

    public function checkout(Request $request): RedirectResponse
    {
        $cart = $this->readCart($request);

        if ($cart === []) {
            return back()->with('error', 'Cart is empty.');
        }

        $batchId = 'ORD-' . now()->format('Ymd-His') . '-' . strtoupper(Str::random(4));
        $created = false;

        foreach ($cart as $foodId => $item) {
            $food = Food::query()->find((int) $foodId);
            if (!$food) {
                continue;
            }

            $quantity = max(1, (int) ($item['quantity'] ?? 1));
            $unitPrice = (float) ($food->price ?? 0);

            Order::query()->create([
                'user_id' => (int) $request->user()->id,
                'food_id' => (int) $food->id,
                'quantity' => $quantity,
                'unit_price' => $unitPrice,
                'total_price' => $unitPrice * $quantity,
                'status' => Order::STATUS_PENDING,
                'batch_id' => $batchId,
            ]);

            $created = true;
        }

        if (!$created) {
            $request->session()->forget('cart');

            return back()->with('error', 'No valid menu items found. Cart was cleared.');
        }

        $request->session()->forget('cart');

        return redirect()
            ->route('orders.my')
            ->with('success', "Order placed: {$batchId}");
    }

    private function readCart(Request $request): array
    {
        $cart = $request->session()->get('cart', []);

        return is_array($cart) ? $cart : [];
    }
}
