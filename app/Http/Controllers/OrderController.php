<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Support\Cart;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        return view('orders.index', [
            'orders' => $request->user()->orders()->with('items')->latest('id')->get(),
        ]);
    }

    public function create(): View|RedirectResponse
    {
        $lines = Cart::lines();

        return $lines->isEmpty() ? redirect()->route('cart') : view('orders.create', compact('lines'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate(['address' => ['required', 'string', 'max:500']]);
        $lines = Cart::lines();

        if ($lines->isEmpty()) {
            return redirect()->route('cart');
        }

        $order = DB::transaction(function () use ($request, $data, $lines): Order {
            $order = $request->user()->orders()->create([
                'address' => $data['address'],
                'total_paise' => $lines->sum('total'),
            ]);
            $order->items()->createMany($lines->map(fn ($line) => [
                'product_name' => $line->product->name,
                'price_paise' => $line->product->price_paise,
                'quantity' => $line->quantity,
            ]));

            return $order;
        });

        Cart::clear();

        return redirect()->route('orders')->with('status', "Order #{$order->id} placed.");
    }
}
