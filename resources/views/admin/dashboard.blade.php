@extends('layout')
@section('title', 'Dashboard')
@section('content')
<h1>Dashboard</h1>
<dl class="stats">@foreach ($stats as $label => $value)<div><dt>{{ $label }}</dt><dd>{{ $value }}</dd></div>@endforeach</dl>
@endsection
