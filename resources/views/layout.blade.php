<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>@yield('title') | {{ config('app.name') }}</title>
    <link rel="stylesheet" href="{{ asset('css/shop.css') }}?v={{ @filemtime(public_path('css/shop.css')) }}">
</head>
<body>
<header>
    <a class="brand" href="{{ route('home') }}">{{ config('app.name') }}</a>
    <nav>
        <a href="{{ route('cart') }}">Cart ({{ App\Support\Cart::count() }})</a>
        @auth
            <a href="{{ route('orders') }}">My orders</a>
            <form method="post" action="{{ route('logout') }}">@csrf<button class="link">Log out</button></form>
        @else
            <a href="{{ route('login') }}">Log in</a>
            <a href="{{ route('register') }}">Register</a>
        @endauth
    </nav>
</header>
<main>
    @if (session('status'))<p class="notice" role="status">{{ session('status') }}</p>@endif
    @if ($errors->any())<ul class="notice error" role="alert">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>@endif
    <h1>@yield('title')</h1>
    @yield('content')
</main>
<footer>© 2026 Mini Shop Pradeep. Trial site: orders are not real and no payment is taken.</footer>
</body>
</html>
