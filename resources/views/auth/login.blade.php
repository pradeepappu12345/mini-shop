@extends('layout')
@section('title', 'Log in')
@section('content')
<form method="post" action="{{ route('login') }}" class="stack">
    @csrf
    <label>Email<input type="email" name="email" value="{{ old('email') }}" autocomplete="email" required></label>
    <label>Password<input type="password" name="password" autocomplete="current-password" required></label>
    <button>Log in</button>
</form>
@endsection
