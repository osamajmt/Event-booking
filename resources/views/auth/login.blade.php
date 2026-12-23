@extends('layout')
@section('title', 'Log in')
@section('content')
<form method="post" class="panel narrow">@csrf
    <h1>Log in</h1>
    <label>Email <input type="email" name="email" value="{{ old('email') }}" required autofocus></label>
    <label>Password <input type="password" name="password" required></label>
    <label class="inline"><input type="checkbox" name="remember"> Keep me logged in</label>
    <button>Log in</button>
</form>
@endsection
