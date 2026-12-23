@extends('layout')
@section('title', 'Your cart')
@section('content')
@if ($lines->isEmpty())
    <p>Your cart is empty. <a href="{{ route('home') }}">Browse products</a></p>
@else
    @include('lines', ['editable' => true])
    <a class="button" href="{{ route('checkout') }}">Go to checkout</a>
@endif
@endsection
