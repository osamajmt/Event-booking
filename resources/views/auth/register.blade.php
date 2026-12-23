@extends('layout')
@section('title', 'Create account')
@section('content')
<form method="post" class="panel narrow">@csrf
    <h1>Create account</h1>
    <label>Name <input name="name" value="{{ old('name') }}" required></label>
    <label>Email <input type="email" name="email" value="{{ old('email') }}" required></label>
    <label>Password (8 characters or more) <input type="password" name="password" minlength="8" required></label>
    <label>Repeat password <input type="password" name="password_confirmation" required></label>
    <button>Create account</button>
</form>
@endsection
