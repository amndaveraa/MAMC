@extends('layouts.app')

@section('title', 'Developer Dashboard')
@section('page-title', 'Dashboard')

@section('content')

<div class="page-heading">

    <h1>Welcome, {{ auth()->user()->name }}!</h1>

    <p>
        Manage and track your Micro-Credential applications.
    </p>

</div>

<!-- Application Statistics -->

<div class="row g-4 mb-4">

    @php
        $statisticCards = [
            ['label' => 'Total Applications', 'value' => $statistics['total'], 'icon' => 'bi-files', 'colour' => 'icon-blue'],
            ['label' => 'Pending Review', 'value' => $statistics['pending'], 'icon' => 'bi-hourglass-split', 'colour' => 'icon-orange'],
            ['label' => 'Approved', 'value' => $statistics['approved'], 'icon' => 'bi-check-circle', 'colour' => 'icon-green'],
            ['label' => 'Rejected', 'value' => $statistics['rejected'], 'icon' => 'bi-x-circle', 'colour' => 'icon-red'],
        ];
    @endphp

    @foreach ($statisticCards as $stat)

        <div class="col-12 col-sm-6 col-xl-3">

            <div class="mamc-card stat-card">

                <div class="stat-icon {{ $stat['colour'] }}">
                    <i class="bi {{ $stat['icon'] }}"></i>
                </div>

                <div class="stat-label">
                    {{ $stat['label'] }}
                </div>

                <div class="stat-value">
                    {{ $stat['value'] }}
                </div>

            </div>

        </div>

    @endforeach

</div>

<!-- Micro-Credential Categories -->

<section class="mb-4">

    <h2 class="section-title">
        Create New Application
    </h2>

    <div class="row g-4">

        @php
            $categories = [
                [
                    'code' => 'UMC',
                    'name' => 'Unbundled Micro-Credential',
                    'description' =>
                        'Develop a Micro-Credential derived from an existing credit-bearing UTeM course.',
                    'class' => 'category-umc',
                ],
                [
                    'code' => 'SAMC',
                    'name' => 'Stand-alone Micro-Credential',
                    'description' =>
                        'Develop an independent Micro-Credential addressing specific knowledge and competencies.',
                    'class' => 'category-samc',
                ],
                [
                    'code' => 'MCE',
                    'name' => 'Executive Micro-Credential',
                    'description' =>
                        'Develop short-term professional development and industry-focused learning programmes.',
                    'class' => 'category-mce',
                ],
            ];
        @endphp

        @foreach ($categories as $category)

            <div class="col-12 col-lg-4">

                <div class="mamc-card category-card
                            {{ $category['class'] }}">

                    <div class="category-code">
                        {{ $category['code'] }}
                    </div>

                    <h3 class="category-name">
                        {{ $category['name'] }}
                    </h3>

                    <p class="category-description">
                        {{ $category['description'] }}
                    </p>

                    <a href="{{ route(
    'developer.applications.create',
    ['category' => strtolower($category['code'])]
) }}"
   class="btn btn-category w-100 mt-3">

    <i class="bi bi-plus-circle me-2"></i>

    Apply Now

</a>

                </div>

            </div>

        @endforeach

    </div>

</section>

<!-- Recent Applications -->

<section class="mamc-card">

    <div class="d-flex justify-content-between
                align-items-center mb-3">

        <h2 class="section-title mb-0">
            Recent Applications
        </h2>

        <button type="button"
                class="btn btn-sm btn-outline-secondary"
                disabled>

            View All

        </button>

    </div>

    <div class="table-responsive">

        <table class="table mamc-table">

            <thead>
                <tr>
                    <th>Reference Number</th>
                    <th>Application Title</th>
                    <th>Category</th>
                    <th>Status</th>
                    <th>Last Updated</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($recentApplications as $application)
                    @php
                        $latestVersion = $application->versions->first();
                        $statusLabels = [
                            'draft' => 'Draft',
                            'pending_review' => 'Pending Review',
                            'under_review' => 'Under Review',
                            'revision_required' => 'Revision Required',
                            'pending_approval' => 'Pending Approval',
                            'approved' => 'Approved',
                            'rejected' => 'Rejected',
                        ];
                    @endphp
                    <tr>
                        <td>{{ $application->application_number }}</td>
                        <td>{{ $latestVersion?->title ?? 'Untitled proposal' }}</td>
                        <td>{{ $application->microCredentialType?->code ?? '—' }}</td>
                        <td>{{ $statusLabels[$application->status] ?? ucfirst(str_replace('_', ' ', $application->status)) }}</td>
                        <td>{{ $application->updated_at?->format('d M Y') }}</td>
                        <td><span class="text-muted">—</span></td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6">
                            <div class="empty-state">
                                <i class="bi bi-folder2-open"></i>
                                <h6>No applications yet</h6>
                                <p>Your Micro-Credential applications will appear here.</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>

        </table>

    </div>

</section>

@endsection
