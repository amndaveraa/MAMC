@extends('layouts.app')

@section('content')
<a href="{{ route('evidence.index', $application) }}" class="btn btn-sm btn-outline-secondary mb-3"><i class="bi bi-paperclip"></i> Supporting documents</a>
@php
    $isUmc = $application->microCredentialType?->code === 'UMC';
    $umcDetail = $version?->umcModuleDetail;
    $credentials = $version?->credentialDetails ?? collect();
@endphp

<div class="container py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h1 class="h3 mb-1">Review Application: {{ $application->application_number }}</h1>
            <p class="text-muted mb-0">
                <span class="d-inline-flex flex-wrap gap-2 mt-2">
                    <span class="border rounded px-3 py-1 bg-white">{{ $application->microCredentialType?->code }}</span>
                    <span class="border rounded px-3 py-1 bg-white">Version: <strong>{{ $version?->version_number ?? '—' }}</strong></span>
                    <span class="border rounded px-3 py-1 bg-white">Status:
                        <strong style="{{ $application->status === 'draft' ? 'color: #c2410c' : '' }}">{{ \Illuminate\Support\Str::headline($application->status) }}</strong>
                    </span>
                </span>
            </p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('applications.pdf', $application) }}" class="btn btn-outline-danger">
                <i class="bi bi-file-earmark-pdf me-1"></i>Download PDF
            </a>
            <a href="{{ route('admin.reviews.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-1"></i>Back to Dashboard
            </a>
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger" role="alert">
            <h2 class="h6 fw-semibold mb-2">Please fix the following errors:</h2>
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="row g-4">
        <!-- Left Column: Proposal Details -->
        <div class="col-lg-7">
            <!-- Proposal Information -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header fw-semibold">Proposal Information</div>
                <div class="card-body">
                    <dl class="row mb-0">
                        <dt class="col-sm-4">Proposal Status</dt>
                        <dd class="col-sm-8">{{ ucfirst($version?->proposal_status ?? '—') }}</dd>

                        <dt class="col-sm-4">Title</dt>
                        <dd class="col-sm-8 fw-semibold">{{ $version?->title ?? '—' }}</dd>

                        <dt class="col-sm-4">Faculty / PTj</dt>
                        <dd class="col-sm-8">{{ $version?->faculty_or_ptj ?? '—' }}</dd>

                        <dt class="col-sm-4">Coordinator / Owner</dt>
                        <dd class="col-sm-8">{{ $version?->coordinator_name ?: ($application->user?->name ?? '—') }}</dd>

                        <dt class="col-sm-4">Field / Discipline</dt>
                        <dd class="col-sm-8">{{ $version?->discipline ?: '—' }}</dd>

                        <dt class="col-sm-4">Delivery Mode</dt>
                        <dd class="col-sm-8">{{ ucwords(str_replace('_', ' ', $version?->delivery_mode ?? '—')) }}</dd>

                        <dt class="col-sm-4">Delivery Language</dt>
                        <dd class="col-sm-8">{{ $version?->delivery_language ?: '—' }}</dd>

                        <dt class="col-sm-4">Proposed Offering Period</dt>
                        <dd class="col-sm-8">{{ $version?->proposed_offering_period ?: '—' }}</dd>

                        <dt class="col-sm-4">Total SLT</dt>
                        <dd class="col-sm-8">{{ $version?->total_slt ?? '—' }} hours</dd>

                        <dt class="col-sm-4">Target Group</dt>
                        <dd class="col-sm-8">{{ $version?->target_group ?? '—' }}</dd>

                        <dt class="col-sm-4">Need / Problem</dt>
                        <dd class="col-sm-8 justify-text">{{ $version?->justification ?? '—' }}</dd>

                        <dt class="col-sm-4">Evidence of Need</dt>
                        <dd class="col-sm-8">
                            {{ ! empty($version?->need_evidence)
                                ? collect($version->need_evidence)->map(fn ($e) => $e === 'other' ? 'Other: ' . $version->need_evidence_other : ucwords(str_replace('_', ' ', $e)))->join(', ')
                                : '—' }}
                        </dd>

                        <dt class="col-sm-4">Added Value</dt>
                        <dd class="col-sm-8 justify-text">{{ $version?->added_value ?: '—' }}</dd>

                        <dt class="col-sm-4">Category Justification</dt>
                        <dd class="col-sm-8 justify-text">{{ $version?->category_justification ?: '—' }}</dd>
                    </dl>
                </div>
            </div>

            <!-- Credential and Recognition -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header fw-semibold">Credential and Recognition</div>
                <div class="card-body">
                    @forelse ($credentials as $cred)
                        <div class="mb-2">
                            <strong>{{ $cred->credential_type === 'certificate' ? 'Certificate' : ucwords(str_replace('_', ' ', $cred->credential_type)) }}</strong>
                            &mdash;
                            <span class="text-muted">
                                {{ ucwords(str_replace('_', ' ', $cred->achievement_level)) }}
                            </span>
                        </div>
                    @empty
                        <p class="text-muted mb-0">No credential details recorded.</p>
                    @endforelse
                </div>
            </div>

            <!-- UMC Module Details (UMC only) -->
            @if ($isUmc && $umcDetail)
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header fw-semibold">UMC Module Details</div>
                    <div class="card-body">
                        <dl class="row mb-0">
                            <dt class="col-sm-5">Parent Program</dt>
                            <dd class="col-sm-7">{{ $umcDetail->parent_program }}</dd>

                            <dt class="col-sm-5">Parent Course</dt>
                            <dd class="col-sm-7">{{ $umcDetail->parent_course_code_name }}</dd>

                            <dt class="col-sm-5">Accreditation Status</dt>
                            <dd class="col-sm-7">{{ $umcDetail->program_accreditation_status }}</dd>

                            <dt class="col-sm-5">Credit / Total SLT</dt>
                            <dd class="col-sm-7">{{ $umcDetail->parent_course_credit }} credit / {{ $umcDetail->parent_course_slt }} hrs</dd>

                            <dt class="col-sm-5">Unbundling Model</dt>
                            <dd class="col-sm-7">{{ ucwords(str_replace('_', ' ', $umcDetail->unbundling_model)) }}</dd>

                            <dt class="col-sm-5">Module Count</dt>
                            <dd class="col-sm-7">{{ $umcDetail->module_count }}</dd>

                            <dt class="col-sm-5">SLT Alignment Confirmed</dt>
                            <dd class="col-sm-7">{{ $umcDetail->slt_alignment_confirmed ? 'Yes' : 'No' }}</dd>
                        </dl>
                    </div>
                </div>
            @endif

            <!-- Document Control and Changes -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header fw-semibold">Document Control and Changes</div>
                <div class="card-body">
                    <dl class="row mb-0">
                        <dt class="col-sm-5">Document Number / Version</dt>
                        <dd class="col-sm-7"><code>{{ $version?->version_number ?? '—' }}</code></dd>

                        <dt class="col-sm-5">Effective Date</dt>
                        <dd class="col-sm-7">{{ $version?->effective_date?->format('d M Y') ?? '—' }}</dd>

                        <dt class="col-sm-5">Summary of Changes</dt>
                        <dd class="col-sm-7">{{ $version?->change_summary ?: '—' }}</dd>

                        <dt class="col-sm-5">Material Change?</dt>
                        <dd class="col-sm-7">{{ $version?->is_material_change ? 'Yes' : 'No' }}</dd>

                        @if ($version?->is_material_change)
                            <dt class="col-sm-5">Affected Components</dt>
                            <dd class="col-sm-7">
                                {{ ! empty($version->affected_components)
                                    ? collect($version->affected_components)->map(function ($c) use ($version) {
                                        if ($c === 'other' && $version->affected_components_other) {
                                            return 'Other: ' . $version->affected_components_other;
                                        }
                                        return ucwords(str_replace('_', ' ', $c));
                                    })->join(', ')
                                    : '—' }}
                            </dd>

                            <dt class="col-sm-5">Follow-up Action</dt>
                            <dd class="col-sm-7">
                                @if ($version->follow_up_action === 'other' && $version->follow_up_action_other)
                                    Other: {{ $version->follow_up_action_other }}
                                @else
                                    {{ ucwords(str_replace('_', ' ', $version->follow_up_action ?? '—')) }}
                                @endif
                            </dd>
                        @endif
                    </dl>
                </div>
            </div>
        </div>

        <!-- Right Column: Academic / Technical Review Form, Review History & Version History -->
        <div class="col-lg-5">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header fw-semibold">Academic / Technical Review (CODL)</div>
                <div class="card-body">
                    <form method="POST" action="{{ route('admin.reviews.store', $application) }}">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label fw-semibold" for="reviewer_name_position">
                                Name / Position <span class="required-mark">*</span>
                            </label>
                            <input type="text"
                                   class="form-control"
                                   id="reviewer_name_position"
                                   name="reviewer_name_position"
                                   value="{{ old('reviewer_name_position', auth()->user()->name . ' — CODL') }}"
                                   required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold d-block">
                                Decision <span class="required-mark">*</span>
                            </label>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="decision" id="decision_support" value="support"
                                       @checked(old('decision') === 'support') required>
                                <label class="form-check-label text-success fw-medium" for="decision_support">
                                    Support
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="decision" id="decision_revise" value="revise"
                                       @checked(old('decision') === 'revise')>
                                <label class="form-check-label text-warning fw-medium" for="decision_revise">
                                    Revise (return to draft)
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="decision" id="decision_not_support" value="not_support"
                                       @checked(old('decision') === 'not_support')>
                                <label class="form-check-label text-danger fw-medium" for="decision_not_support">
                                    Not Support
                                </label>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold" for="review_date">
                                Date <span class="required-mark">*</span>
                            </label>
                            <input type="date"
                                   class="form-control"
                                   id="review_date"
                                   name="review_date"
                                   value="{{ old('review_date', now()->toDateString()) }}"
                                   required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold" for="notes">Notes / Remarks</label>
                            <textarea class="form-control"
                                      id="notes"
                                      name="notes"
                                      rows="4"
                                      placeholder="Optional feedback or revision instructions...">{{ old('notes') }}</textarea>
                        </div>

                        <button type="submit" class="btn btn-primary w-100">
                            Save Review Decision
                        </button>
                    </form>
                </div>
            </div>

            @if ($application->academicReviews->isNotEmpty())
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header fw-semibold">Review History</div>
                    <div class="card-body">
                        @foreach ($application->academicReviews as $review)
                            <div class="{{ !$loop->last ? 'border-bottom pb-3 mb-3' : '' }}">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <strong>{{ $review->reviewer_name_position }}</strong>
                                    <span class="badge {{ $review->decision === 'support' ? 'bg-success' : ($review->decision === 'revise' ? 'bg-warning text-dark' : 'bg-danger') }}">
                                        {{ ucwords(str_replace('_', ' ', $review->decision)) }}
                                    </span>
                                </div>
                                <div class="small text-muted mb-1">
                                    {{ $review->review_date?->format('d M Y') }}
                                </div>
                                @if ($review->notes)
                                    <p class="mb-0 small">{{ $review->notes }}</p>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            @if ($application->versions->count() > 1)
                <div class="card border-0 shadow-sm">
                    <div class="card-header fw-semibold">Version History</div>
                    <div class="card-body">
                        @foreach ($application->versions as $ver)
                            <div class="{{ !$loop->last ? 'border-bottom pb-2 mb-2' : '' }}">
                                <div class="d-flex justify-content-between align-items-center">
                                    <strong><code>{{ $ver->version_number }}</code></strong>
                                    <span class="badge {{ $loop->first ? 'bg-primary' : 'bg-secondary' }}">
                                        {{ $loop->first ? 'Current' : 'Snapshot' }}
                                    </span>
                                </div>
                                <div class="small text-muted">
                                    {{ ucfirst($ver->proposal_status) }} &bull;
                                    {{ $ver->created_at?->format('d M Y, H:i') ?? '—' }}
                                </div>
                                @if ($ver->change_summary)
                                    <div class="small mt-1">{{ $ver->change_summary }}</div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection