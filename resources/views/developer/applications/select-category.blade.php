@extends('layouts.app')

@section('title', 'New Application')
@section('page-title', 'New Application')

@section('content')

<nav aria-label="Breadcrumb" class="mb-4">

    <ol class="breadcrumb mb-0">

        <li class="breadcrumb-item">
            <a href="{{ route('developer.dashboard') }}">
                Dashboard
            </a>
        </li>

        <li class="breadcrumb-item active"
            aria-current="page">
            New Application
        </li>

    </ol>

</nav>

<div class="page-heading">

    <h1>Select Micro-Credential Category</h1>

    <p>
        Choose the category that best describes your
        proposed Micro-Credential application.
    </p>

</div>

<div class="row g-4">

    @forelse ($categories as $category)

        @php
            $details = match ($category->code) {
                'UMC' => [
                    'icon' => 'bi-diagram-3',
                    'description' =>
                        'A Micro-Credential derived from an existing credit-bearing UTeM course.',
                ],
                'SAMC' => [
                    'icon' => 'bi-book',
                    'description' =>
                        'An independent Micro-Credential addressing specific knowledge and competencies.',
                ],
                'MCE' => [
                    'icon' => 'bi-briefcase',
                    'description' =>
                        'A short-term Micro-Credential for professional development and industry-focused learning.',
                ],
                default => [
                    'icon' => 'bi-mortarboard',
                    'description' => $category->description,
                ],
            };
        @endphp

        <div class="col-12 col-lg-4">

            <div class="mamc-card category-card
                        category-selection-card
                        category-{{ strtolower($category->code) }}">

                <div class="category-selection-icon">

                    <i class="bi {{ $details['icon'] }}"></i>

                </div>

                <div class="category-code">
                    {{ $category->code }}
                </div>

                <h2 class="category-name">
                    {{ $category->name }}
                </h2>

                <p class="category-description">
                    {{ $details['description'] }}
                </p>

                <a
                    href="{{ route(
                        'developer.applications.create',
                        ['category' => strtolower($category->code)]
                    ) }}"
                    class="btn btn-category w-100 mt-4">

                    Select {{ $category->code }}

                    <i class="bi bi-arrow-right ms-2"></i>

                </a>

            </div>

        </div>

    @empty

        <div class="col-12">

            <div class="mamc-card empty-state">

                <i class="bi bi-exclamation-circle"></i>

                <h6>No available categories</h6>

                <p>
                    Please contact the CODL administrator
                    for further assistance.
                </p>

            </div>

        </div>

    @endforelse

</div>

<div class="mamc-card mt-4">

    <div class="d-flex align-items-start gap-3">

        <i class="bi bi-info-circle fs-4 text-primary"></i>

        <div>

            <h6 class="fw-semibold">
                Before proceeding
            </h6>

            <p class="text-muted mb-0">
                Ensure that the selected category is appropriate
                for your proposed Micro-Credential. Applications
                are subject to academic and technical review
                and the relevant UTeM approval requirements.
            </p>

        </div>

    </div>

</div>

<div class="mt-4">

    <a href="{{ route('developer.dashboard') }}"
       class="btn btn-outline-secondary">

        <i class="bi bi-arrow-left me-2"></i>
        Back to Dashboard

    </a>

</div>

@endsection
