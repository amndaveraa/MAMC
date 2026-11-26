@extends('layouts.app')

@section('title', 'CODL Admin Dashboard')
@section('page-title', 'Dashboard')

@section('content')

<div class="page-heading">

    <h1>Welcome, {{ auth()->user()->name }}!</h1>

    <p>
        Monitor and manage Micro-Credential applications.
    </p>

</div>

<!-- Overall Application Statistics -->

<div class="row g-4 mb-4">

    @php
        $statistics = [
            [
                'label' => 'Total Applications',
                'value' => 0,
                'icon' => 'bi-files',
                'colour' => 'icon-blue',
            ],
            [
                'label' => 'Pending Review',
                'value' => 0,
                'icon' => 'bi-hourglass-split',
                'colour' => 'icon-orange',
            ],
            [
                'label' => 'Approved',
                'value' => 0,
                'icon' => 'bi-check-circle',
                'colour' => 'icon-green',
            ],
            [
                'label' => 'Rejected',
                'value' => 0,
                'icon' => 'bi-x-circle',
                'colour' => 'icon-red',
            ],
        ];
    @endphp

    @foreach ($statistics as $stat)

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

<!-- Applications by Category -->

<section class="mb-4">

    <h2 class="section-title">
        Applications by Category
    </h2>

    <div class="row g-4">

        @php
            $categories = [
                [
                    'code' => 'UMC',
                    'name' => 'Unbundled Micro-Credential',
                    'class' => 'category-umc',
                    'total' => 0,
                ],
                [
                    'code' => 'SAMC',
                    'name' => 'Stand-alone Micro-Credential',
                    'class' => 'category-samc',
                    'total' => 0,
                ],
                [
                    'code' => 'MCE',
                    'name' => 'Executive Micro-Credential',
                    'class' => 'category-mce',
                    'total' => 0,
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

                    <div class="stat-value mt-2">
                        {{ $category['total'] }}
                    </div>

                    <div class="stat-label">
                        Total Applications
                    </div>

                    <hr>

                    <div class="d-flex
                                justify-content-between mb-2">

                        <span class="text-muted">Pending</span>
                        <strong>0</strong>

                    </div>

                    <div class="d-flex
                                justify-content-between mb-2">

                        <span class="text-success">Approved</span>
                        <strong>0</strong>

                    </div>

                    <div class="d-flex justify-content-between">

                        <span class="text-danger">Rejected</span>
                        <strong>0</strong>

                    </div>

                </div>

            </div>

        @endforeach

    </div>

</section>

<!-- Applications Awaiting Review -->

<section class="mamc-card">

    <div class="d-flex justify-content-between
                align-items-center mb-3">

        <h2 class="section-title mb-0">
            Applications Awaiting Review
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
                    <th>Applicant</th>
                    <th>Application Title</th>
                    <th>Category</th>
                    <th>Status</th>
                    <th>Submitted Date</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>
                <tr>
                    <td colspan="7">

                        <div class="empty-state">

                            <i class="bi bi-clipboard-check"></i>

                            <h6>No pending applications</h6>

                            <p>
                                Applications submitted for academic
                                and technical review will appear here.
                            </p>

                        </div>

                    </td>
                </tr>
            </tbody>

        </table>

    </div>

</section>

@endsection
