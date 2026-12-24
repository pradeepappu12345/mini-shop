@extends('layout')
@section('title', 'Products Items')
@section('content')
<h2>Welcome to Mini Shop Pradeep</h2>
<div class="grid">
    @forelse ($products as $product)
        <article>
            <h2>{{ $product->name }}</h2>
            <p>{{ $product->description }}</p>
            <strong>{{ App\Support\Money::format($product->price_paise) }}</strong>
            <form method="post" action="{{ route('cart.add', $product) }}">@csrf<button class="add-to-cart" aria-label="Add {{ $product->name }} to cart">Add to cart</button></form>
        </article>
    @empty
        <p>No products yet.</p>
    @endforelse
</div>
@endsection
