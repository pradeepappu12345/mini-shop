<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Support\Cart;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CartController extends Controller
{
    public function index(): View
    {
        return view('cart', ['lines' => Cart::lines()]);
    }

    public function store(Product $product): RedirectResponse
    {
        Cart::add($product);

        return back()->with('status', "{$product->name} added to cart.");
    }

    public function destroy(Product $product): RedirectResponse
    {
        Cart::remove($product);

        return back()->with('status', "{$product->name} removed.");
    }
}
