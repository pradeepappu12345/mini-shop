@extends('layout')
@section('title', 'Checkout')
@section('content')
@include('lines', ['editable' => false])
<form method="post" action="{{ route('checkout') }}" class="stack">
    @csrf
    <label>Delivery address<textarea name="address" rows="3" maxlength="500" required>{{ old('address') }}</textarea></label>
    <button>Place test order</button>
</form>
@endsection
