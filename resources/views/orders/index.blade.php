@extends('layout')
@section('title', 'My orders')
@section('content')
@forelse ($orders as $order)
    <article class="order">
        <h2>Order #{{ $order->id }}</h2>
        <p>{{ $order->created_at->format('d M Y') }}, {{ App\Support\Money::format($order->total_paise) }}</p>
        <ul>@foreach ($order->items as $item)<li>{{ $item->quantity }} × {{ $item->product_name }}</li>@endforeach</ul>
    </article>
@empty
    <p>You have no orders yet.</p>
@endforelse
@endsection
