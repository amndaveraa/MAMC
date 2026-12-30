@extends('layouts.app')

@section('title', 'Review History')

@section('content')
<h1 class="h4 mb-4">{{ auth()->user()->isCodlAdmin() ? 'Review History' : 'Application History' }}</h1>

<div class="card table-responsive">
    <table class="table align-middle mb-0">
        <thead><tr><th>Date</th><th>Application</th><th>Title</th><th>Reviewer</th><th>Decision</th><th>Notes</th><th></th></tr></thead>
        <tbody>
            @forelse ($reviews as $review)
                <tr>
                    <td>{{ $review->review_date->format('d/m/Y') }}</td>
                    <td>{{ $review->application->application_number }}</td>
                    <td>{{ $review->application->versions->sortByDesc('id')->first()?->title ?? 'Untitled' }}</td>
                    <td>{{ $review->reviewer_name_position }}</td>
                    <td>{{ \Illuminate\Support\Str::headline($review->decision) }}</td>
                    <td>{{ $review->notes ?? '-' }}</td>
                    <td>@if (! auth()->user()->isCodlAdmin() || $review->application->status !== 'draft')<a href="{{ route('applications.pdf', $review->application) }}">PDF</a> | @endif <a href="{{ route('timeline', $review->application) }}">Timeline</a></td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center text-muted py-4">No reviews recorded yet.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-3">{{ $reviews->links() }}</div>
@endsection
