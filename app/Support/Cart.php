<?php

namespace App\Support;

use App\Models\Product;
use Illuminate\Support\Collection;

class Cart
{
    public const MAX_QUANTITY = 20;

    public static function add(Product $product): void
    {
        $quantity = session("cart.{$product->id}", 0) + 1;
        session(["cart.{$product->id}" => min($quantity, self::MAX_QUANTITY)]);
    }

    public static function remove(Product $product): void
    {
        session()->forget("cart.{$product->id}");
    }

    public static function clear(): void
    {
        session()->forget('cart');
    }

    public static function count(): int
    {
        return array_sum(session('cart', []));
    }

    /** @return Collection<int, object{product: Product, quantity: int, total: int}> */
    public static function lines(): Collection
    {
        $cart = session('cart', []);

        return Product::findMany(array_keys($cart))->map(fn (Product $product) => (object) [
            'product' => $product,
            'quantity' => $cart[$product->id],
            'total' => $product->price_paise * $cart[$product->id],
        ])->toBase();
    }
}
