@extends('layout')
@section('title', 'Manage events')
@section('content')
<h1>Manage events</h1>
<p><a class="button" href="{{ route('admin.events.create') }}">Add event</a></p>
<div class="scroll"><table>
    <tr><th>Title</th><th>Starts</th><th>Price</th><th>Free / total</th><th>Status</th><th></th></tr>
    @foreach ($events as $e)
        <tr>
            <td><a href="{{ route('events.show', $e) }}">{{ $e->title }}</a></td><td>{{ $e->starts_at->format('d M Y H:i') }}</td>
            <td>${{ $e->price }}</td><td>{{ $e->available_seats_count }} / {{ $e->seats_count }}</td>
            <td><span class="tag {{ $e->status }}">{{ $e->status }}</span></td>
            <td class="actions">
                <a href="{{ route('admin.events.edit', $e) }}">Edit</a>
                <form method="post" action="{{ route('admin.events.destroy', $e) }}" onsubmit="return confirm('Delete this event?')">@csrf @method('DELETE')<button class="link">Delete</button></form>
            </td>
        </tr>
    @endforeach
</table></div>
@include('pager', ['page' => $events])
@endsection
