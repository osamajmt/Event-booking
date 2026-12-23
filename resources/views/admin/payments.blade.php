@extends('layout')
@section('title', 'Payments')
@section('content')
<h1>Payments</h1>
<div class="scroll"><table>
    <tr><th>Reference</th><th>User</th><th>Event</th><th>Method</th><th>Amount</th><th>Status</th><th>Date</th></tr>
    @foreach ($payments as $p)
        <tr><td>{{ $p->transaction_ref ?? '-' }}</td><td>{{ $p->booking->user->email }}</td><td>{{ $p->booking->seat->event->title }}</td>
            <td>{{ $p->method }}</td><td>${{ $p->amount }}</td><td><span class="tag {{ $p->status }}">{{ $p->status }}</span></td><td>{{ $p->created_at }}</td></tr>
    @endforeach
</table></div>
@include('pager', ['page' => $payments])
@endsection
