@extends('layout')
@section('title', 'Register')
@section('content')
<form method="post" action="{{ route('register') }}" class="stack">
    @csrf
    <label>Name<input name="name" value="{{ old('name') }}" autocomplete="name" required></label>
    <label>Email<input type="email" name="email" value="{{ old('email') }}" autocomplete="email" required></label>
    <label>Password (8 characters or more)<input type="password" name="password" minlength="8" autocomplete="new-password" required></label>
    <label>Repeat password<input type="password" name="password_confirmation" autocomplete="new-password" required></label>
    <button>Create account</button>
</form>
@endsection
