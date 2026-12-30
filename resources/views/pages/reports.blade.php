@extends('layouts.app')

@section('title', 'Reports')

@section('content')
<div class="d-flex justify-content-between mb-4">
    <h1 class="h4">Reports</h1>
    <a class="btn btn-outline-primary" href="{{ route('admin.reviews.export') }}">Export all to CSV</a>
</div>

<div class="card table-responsive">
    <table class="table mb-0">
        <thead>
            <tr>
                <th>Category</th>
                @foreach ($statuses as $status)
                    <th>{{ \Illuminate\Support\Str::headline($status) }}</th>
                @endforeach
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($categories as $code)
                @php($rows = $applications->where('microCredentialType.code', $code))
                <tr>
                    <th>{{ $code }}</th>
                    @foreach ($statuses as $status)
                        <td>{{ $rows->where('status', $status)->count() }}</td>
                    @endforeach
                    <td>{{ $rows->count() }}</td>
                </tr>
            @endforeach
            <tr class="table-light">
                <th>Total</th>
                @foreach ($statuses as $status)
                    <th>{{ $applications->where('status', $status)->count() }}</th>
                @endforeach
                <th>{{ $applications->count() }}</th>
            </tr>
        </tbody>
    </table>
</div>

<h2 class="h5 mt-4">Due for periodic review</h2>
<ul class="list-group">
    @forelse ($due as $application)
        <li class="list-group-item d-flex justify-content-between">
            <a href="{{ route('timeline', $application) }}">{{ $application->application_number }}</a>
            <span class="{{ $application->review_due->isPast() ? 'text-danger' : '' }}">
                {{ $application->review_due->isPast() ? 'Overdue since' : 'Due' }} {{ $application->review_due->format('d/m/Y') }}
            </span>
        </li>
    @empty
        <li class="list-group-item text-muted">Nothing is due in the next 90 days.</li>
    @endforelse
</ul>
@endsection
