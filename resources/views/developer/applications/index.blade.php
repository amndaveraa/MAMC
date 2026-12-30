@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h1 class="h3 mb-1">My Micro-Credential Applications</h1>
            <p class="text-muted mb-0">
                Manage drafts, submit proposals to CODL, and track application status.
            </p>
        </div>
        <a href="{{ route('developer.applications.select-category') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1"></i>New Application
        </a>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger" role="alert">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Status Summary Cards -->
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3 col-lg">
            <a href="{{ route('developer.applications.index') }}" class="text-decoration-none">
                <div class="card h-100 border-0 shadow-sm {{ $status === '' ? 'border border-primary' : '' }}">
                    <div class="card-body">
                        <div class="text-muted small">Total Applications</div>
                        <div class="h4 fw-bold text-dark mb-0">{{ $counts['all'] }}</div>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-6 col-md-3 col-lg">
            <a href="{{ route('developer.applications.index', ['status' => 'draft']) }}" class="text-decoration-none">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body">
                        <div class="text-muted small">Drafts</div>
                        <div class="h4 fw-bold text-secondary mb-0">{{ $counts['draft'] }}</div>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-6 col-md-3 col-lg">
            <a href="{{ route('developer.applications.index', ['status' => 'pending_review']) }}" class="text-decoration-none">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body">
                        <div class="text-muted small">Pending Review</div>
                        <div class="h4 fw-bold text-warning mb-0">{{ $counts['pending_review'] }}</div>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-6 col-md-3 col-lg">
            <a href="{{ route('developer.applications.index', ['status' => 'approved']) }}" class="text-decoration-none">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body">
                        <div class="text-muted small">Approved</div>
                        <div class="h4 fw-bold text-success mb-0">{{ $counts['approved'] }}</div>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-6 col-md-3 col-lg">
            <a href="{{ route('developer.applications.index', ['status' => 'rejected']) }}" class="text-decoration-none">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body">
                        <div class="text-muted small">Rejected</div>
                        <div class="h4 fw-bold text-danger mb-0">{{ $counts['rejected'] }}</div>
                    </div>
                </div>
            </a>
        </div>
    </div>

    <!-- Search & Filter Bar -->
    <div class="card border-0 shadow-sm mb-3">
        <div class="card-body">
            <form method="GET" action="{{ route('developer.applications.index') }}" class="row g-2 align-items-end">
                <div class="col-md-5">
                    <label for="search" class="form-label small fw-semibold mb-1">Search</label>
                    <input type="text"
                           id="search"
                           name="search"
                           class="form-control"
                           placeholder="Reference, title, faculty, or version..."
                           value="{{ $search }}">
                </div>
                <div class="col-md-3">
                    <label for="category" class="form-label small fw-semibold mb-1">Category</label>
                    <select id="category" name="category" class="form-select">
                        <option value="">All Categories</option>
                        @foreach ($categories as $cat)
                            <option value="{{ $cat->code }}" @selected($category === $cat->code)>
                                {{ $cat->code }} — {{ $cat->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label for="status" class="form-label small fw-semibold mb-1">Status</label>
                    <select id="status" name="status" class="form-select">
                        <option value="">All Statuses</option>
                        <option value="draft" @selected($status === 'draft')>Draft</option>
                        <option value="submitted" @selected($status === 'pending_review')>Pending Review</option>
                        <option value="approved" @selected($status === 'approved')>Approved</option>
                        <option value="rejected" @selected($status === 'rejected')>Rejected</option>
                    </select>
                </div>
                <div class="col-md-2 d-flex gap-2">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-search me-1"></i>Filter
                    </button>
                    @if ($search !== '' || $category !== '' || $status !== '')
                        <a href="{{ route('developer.applications.index') }}" class="btn btn-outline-secondary">
                            Reset
                        </a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    <!-- Applications Table -->
    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Reference</th>
                        <th>Title</th>
                        <th>Category</th>
                        <th>Version</th>
                        <th>Status</th>
                        <th>Last Updated</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($applications as $app)
                        @php
                            $latestVersion = $app->versions->first();
                            $badgeClass = match ($app->status) {
                                'draft' => 'bg-secondary',
                                'pending_review' => 'bg-warning text-dark',
                                'approved' => 'bg-success',
                                'rejected' => 'bg-danger',
                                default => 'bg-light text-dark',
                            };
                        @endphp
                        <tr>
                            <td class="fw-semibold text-nowrap">{{ $app->application_number }}</td>
                            <td>
                                <div class="fw-medium">{{ $latestVersion?->title ?? 'Untitled Proposal' }}</div>
                                <div class="small text-muted">{{ $latestVersion?->faculty_or_ptj ?? '—' }}</div>
                            </td>
                            <td>
                                <span class="badge bg-info text-dark">
                                    {{ $app->microCredentialType?->code ?? '—' }}
                                </span>
                            </td>
                            <td class="text-nowrap">
                                <code>{{ $latestVersion?->version_number ?? '—' }}</code>
                            </td>
                            <td>
                                <span class="badge {{ $badgeClass }}">
                                    {{ \Illuminate\Support\Str::headline($app->status) }}
                                </span>
                            </td>
                            <td class="text-muted small text-nowrap">
                                {{ $app->updated_at?->format('d M Y, H:i') ?? '—' }}
                            </td>
                            <td class="text-end text-nowrap">
                                <a href="{{ route('applications.pdf', $app) }}"
                                   class="btn btn-sm btn-outline-danger me-1"
                                   title="Download PDF">
                                    <i class="bi bi-file-earmark-pdf"></i>
                                </a>
                                <a href="{{ route('timeline', $app) }}" class="btn btn-sm btn-outline-secondary">Timeline</a>

                                @if ($app->status === 'draft')
                                    <a href="{{ route('developer.applications.edit', $app) }}"
                                       class="btn btn-sm btn-outline-primary me-1">
                                        <i class="bi bi-pencil-square me-1"></i>Edit
                                    </a>

                                    <form method="POST"
                                          action="{{ route('developer.applications.submit', $app) }}"
                                          class="d-inline"
                                          onsubmit="return confirm('Submit this application to CODL for Academic / Technical Review? You will not be able to edit it after submission.');">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-success me-1">
                                            <i class="bi bi-send me-1"></i>Submit
                                        </button>
                                    </form>

                                    <form method="POST"
                                          action="{{ route('developer.applications.destroy', $app) }}"
                                          class="d-inline"
                                          onsubmit="return confirm('Delete this draft permanently?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                @else
                                    <a href="{{ route('developer.applications.edit', $app) }}"
                                       class="btn btn-sm btn-outline-secondary">
                                        <i class="bi bi-eye me-1"></i>View
                                    </a>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">
                                No applications match your criteria.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($applications->hasPages())
            <div class="card-footer bg-white d-flex flex-wrap justify-content-between align-items-center gap-2">
                <div class="small text-muted">
                    Showing {{ $applications->firstItem() }}–{{ $applications->lastItem() }} of {{ $applications->total() }} applications
                </div>
                <div>
                    {{ $applications->links() }}
                </div>
            </div>
        @endif
    </div>
</div>
@endsection