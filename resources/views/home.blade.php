@extends('layout')
@section('title', 'Products Items')
@section('content')
<h2>Welcome to Mini Shop Pradeep</h2>
@php
    $photo = fn (string $id, int $w = 1200) => "https://images.unsplash.com/photo-{$id}?auto=format&fit=crop&w={$w}&q=75";
    $hero = [
        ['image' => $photo('1441986300917-64674bd600d8'), 'alt' => 'Clothes and bags on open shelves in a bright shop', 'title' => 'New season arrivals', 'text' => 'Everyday style for work, study and weekends.'],
        ['image' => $photo('1483985988355-763728e1935b'), 'alt' => 'Smiling shopper holding paper shopping bags', 'title' => 'Treat yourself today', 'text' => 'Fresh picks across the whole shop.'],
        ['image' => $photo('1553062407-98eeb64c6a62'), 'alt' => 'Navy backpack standing in soft daylight', 'title' => 'Carry it all in style', 'text' => 'Backpacks made for the daily commute.'],
    ];
    $promos = [
        ['image' => $photo('1521572163474-6864f9cf17ab'), 'alt' => 'Plain tee on a model', 'title' => 'Tees you will live in', 'text' => 'Soft cotton basics.'],
        ['image' => $photo('1514228742587-6b1558fcca3d'), 'alt' => 'White ceramic mug on a table', 'title' => 'Slow mornings', 'text' => 'Mugs for every cup.'],
        ['image' => $photo('1531346878377-a5be20888e57'), 'alt' => 'Notebooks and a pen on a desk', 'title' => 'Plan, write, repeat', 'text' => 'Notebooks for tidy desks.'],
    ];
    $categories = [
        ['Fashion', $photo('1521572163474-6864f9cf17ab', 600)],
        ['Bags', $photo('1553062407-98eeb64c6a62', 600)],
        ['Home and desk', $photo('1507473885765-e6ed057f782c', 600)],
        ['Stationery', $photo('1531346878377-a5be20888e57', 600)],
    ];
@endphp

@include('slider', ['slides' => $hero, 'label' => 'Featured offers', 'class' => 'hero', 'height' => 500])

<h3 class="section-title">Shop by category</h3>
<div class="categories">
    @foreach ($categories as [$label, $image])
        <a class="category" href="#products">
            <img src="{{ $image }}" alt="{{ $label }}" width="600" height="400" loading="lazy" decoding="async">
            <span>{{ $label }}</span>
        </a>
    @endforeach
</div>

@include('slider', ['slides' => $promos, 'label' => 'Promotions', 'class' => 'promo', 'height' => 320, 'interval' => 4000])

<h3 class="section-title" id="products">Featured products</h3>
<div class="grid">
    @forelse ($products as $product)
        <article class="product-card">
            <div class="product-media">
                @if ($product->image_url)
                    <img src="{{ $product->image_url }}" alt="{{ $product->name }}" width="800" height="600" loading="lazy" decoding="async">
                @else
                    <span aria-hidden="true">{{ mb_strtoupper(mb_substr($product->name, 0, 1)) }}</span>
                @endif
            </div>
            <div class="product-body">
                <h2>{{ $product->name }}</h2>
                <p>{{ $product->description }}</p>
                <strong class="price">{{ App\Support\Money::format($product->price_paise) }}</strong>
                <form method="post" action="{{ route('cart.add', $product) }}">@csrf<button class="add-to-cart" aria-label="Add {{ $product->name }} to cart">Add to cart</button></form>
            </div>
        </article>
    @empty
        <p>No products yet.</p>
    @endforelse
</div>
<script src="{{ asset('js/slider.js') }}" defer></script>
@endsection
