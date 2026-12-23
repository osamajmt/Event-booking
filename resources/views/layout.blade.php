<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Events') | Event Booking</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
<nav>
    <a class="brand" href="{{ route('events.index') }}">Event Booking</a>
    <a href="{{ route('events.index') }}">Events</a>
    @auth
        <a href="{{ route('bookings.index') }}">My bookings</a>
        @if (auth()->user()->isAdmin())
            <a href="{{ route('admin.dashboard') }}">Dashboard</a>
            <a href="{{ route('admin.events.index') }}">Manage events</a>
            <a href="{{ route('admin.bookings') }}">All bookings</a>
            <a href="{{ route('admin.payments') }}">Payments</a>
        @endif
        <form method="post" action="{{ route('logout') }}" class="push">@csrf<button class="link">Log out ({{ auth()->user()->name }})</button></form>
    @else
        <a class="push" href="{{ route('login') }}">Log in</a>
        <a href="{{ route('register') }}">Create account</a>
    @endauth
</nav>
<main>
    @if (session('success'))<p class="note ok" role="status">{{ session('success') }}</p>@endif
    @if (session('error'))<p class="note bad" role="alert">{{ session('error') }}</p>@endif
    @if ($errors->any())
        <ul class="note bad" role="alert">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
    @endif
    @yield('content')
</main>
</body>
</html>
