@extends('layouts.app')

@section('title', 'Notifications')

@section('content')
<h1 class="h4 mb-4">Notifications</h1>
<div class="list-group">
    @forelse ($items as $item)
        <a class="list-group-item list-group-item-action {{ $item->read_at ? '' : 'fw-semibold' }}" href="{{ route('timeline', $item->data['application_id']) }}">
            {{ $item->data['message'] }}
            <div class="small text-muted">{{ $item->created_at->diffForHumans() }}</div>
        </a>
    @empty
        <div class="list-group-item text-muted">No notifications.</div>
    @endforelse
</div>
@endsection
