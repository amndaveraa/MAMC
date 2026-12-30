@extends('layouts.app')

@section('title', 'Status Timeline')

@section('content')
<h1 class="h4 mb-4">Status Timeline: {{ $application->application_number }}</h1>
<ul class="list-group">
    @forelse ($events as $event)
        <li class="list-group-item">
            <strong>{{ \Illuminate\Support\Str::headline($event->new_status) }}</strong> ({{ $event->version_number }})
            <div class="small text-muted">{{ \Illuminate\Support\Carbon::parse($event->changed_at)->format('d/m/Y H:i') }} by {{ $event->name ?? 'System' }}</div>
        </li>
    @empty
        <li class="list-group-item text-muted">No status changes recorded yet.</li>
    @endforelse
</ul>
@endsection
