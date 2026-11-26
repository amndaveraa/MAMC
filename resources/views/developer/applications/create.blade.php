
@extends('layouts.app')

@section('title', 'Create Application')
@section('page-title', 'Create Application')

@section('content')

@php
    $isUmc = $microCredentialType->code === 'UMC';
@endphp

<!-- Breadcrumb -->

<nav aria-label="Breadcrumb" class="mb-4">

    <ol class="breadcrumb mb-0">

        <li class="breadcrumb-item">
            <a href="{{ route('developer.dashboard') }}">
                Dashboard
            </a>
        </li>

        <li class="breadcrumb-item">
            <a href="{{ route('developer.applications.select-category') }}">
                New Application
            </a>
        </li>

        <li class="breadcrumb-item active"
            aria-current="page">

            {{ $microCredentialType->code }}

        </li>

    </ol>

</nav>

<!-- Page Heading -->

<div class="page-heading">

    <h1>New Micro-Credential Application</h1>

</div>

<!-- Selected Category -->

<div class="application-category-banner
            category-{{ strtolower($microCredentialType->code) }}
            mb-4">

    <h2 class="application-category-title">

        {{ $microCredentialType->code }}
        &mdash;
        {{ $microCredentialType->name }}

    </h2>

    <p class="application-category-status mb-0">
    Proposal Status:
    <span style="color: #15803d !important; font-weight: 600;">
        New
    </span>
</p>

</div>

<!-- Application Navigation -->


<!-- Application Navigation -->

<nav class="application-tabs mb-4"
     aria-label="Application sections">

    <button
        type="button"
        class="application-tab active"
        data-application-tab="proposal"
        aria-controls="proposalSection"
        aria-current="step">

        Proposal

    </button>

    <button
        type="button"
        class="application-tab"
        data-application-tab="learning-design"
        aria-controls="learningDesignSection">

        Learning Design

    </button>

    <button
        type="button"
        class="application-tab"
        disabled>

        Credential

    </button>

    @if ($isUmc)

        <button
            type="button"
            class="application-tab"
            disabled>

            Modules

        </button>

    @endif

    <button
        type="button"
        class="application-tab"
        disabled>

        Preview

    </button>

</nav>

<!-- Proposal Information -->

<section id="proposalSection"
         class="mamc-card application-form-card">

    <div class="form-section-heading">

        <div>

            <h2 class="section-title mb-1">
                Proposal Information
            </h2>

            <p class="text-muted mb-0">

                Provide the basic information about
                your proposed Micro-Credential.

            </p>

        </div>

    </div>

    <p class="required-note mt-3">

        Fields marked with
        <span class="required-mark">*</span>
        are required.

    </p>

    <div id="proposalForm">

        <div class="row g-4">

            <!-- Micro-Credential Title -->

            <div class="col-12">

                <label for="title" class="form-label">

                    Micro-Credential Title
                    <span class="required-mark">*</span>

                </label>

                <input type="text"
                       name="title"
                       id="title"
                       class="form-control"
                       maxlength="255"
                       placeholder="Enter the proposed Micro-Credential title"
                       required>

                <div class="form-text">

                    Use a clear and descriptive title
                    that reflects the intended learning.

                </div>

            </div>

            <!-- Faculty / PTj -->

            <div class="col-md-6">

                <label for="faculty_or_ptj"
                       class="form-label">

                    Faculty / PTj
                    <span class="required-mark">*</span>

                </label>

                <input type="text"
                       name="faculty_or_ptj"
                       id="faculty_or_ptj"
                       class="form-control"
                       maxlength="255"
                       placeholder="Enter faculty or responsibility centre"
                       required>

            </div>

            <!-- Coordinator / Academic Owner -->

            <div class="col-md-6">

                <label for="academic_owner"
                       class="form-label">

                    Coordinator / Academic Owner
                    <span class="required-mark">*</span>

                </label>

                <input type="text"
                       name="academic_owner"
                       id="academic_owner"
                       class="form-control"
                       maxlength="255"
                       placeholder="Enter coordinator or academic owner"
                       required>

            </div>

            <!-- Field / Discipline -->

            <div class="col-md-6">

                <label for="field_of_discipline"
                       class="form-label">

                    Field / Discipline
                    <span class="required-mark">*</span>

                </label>

                <input type="text"
                       name="field_of_discipline"
                       id="field_of_discipline"
                       class="form-control"
                       maxlength="255"
                       placeholder="Enter field or discipline"
                       required>

            </div>

            <!-- Language of Instruction -->

            <div class="col-md-6">

                <label for="language_of_instruction"
                       class="form-label">

                    Language of Instruction
                    <span class="required-mark">*</span>

                </label>

                <input type="text"
                       name="language_of_instruction"
                       id="language_of_instruction"
                       class="form-control"
                       maxlength="255"
                       placeholder="Enter language of instruction"
                       required>

                <div class="form-text">

                    Specify the language or languages
                    used for teaching and learning.

                </div>

            </div>

            <!-- Target Group -->

            <div class="col-12">

                <label for="target_group"
                       class="form-label">

                    Target Group
                    <span class="required-mark">*</span>

                </label>

                <textarea name="target_group"
                          id="target_group"
                          class="form-control"
                          rows="3"
                          placeholder="Describe the intended participants"
                          required></textarea>

                <div class="form-text">

                    For example: students, graduates,
                    professionals or industry employees.

                </div>

            </div>

            <!-- Delivery Mode -->

            <div class="col-md-6">

                <label for="delivery_mode"
                       class="form-label">

                    Delivery Mode
                    <span class="required-mark">*</span>

                </label>

                <select name="delivery_mode"
                        id="delivery_mode"
                        class="form-select"
                        required>

                    <option value="" selected disabled>
                        Select delivery mode
                    </option>

                    <option value="face_to_face">
                        Face-to-Face
                    </option>

                    <option value="online">
                        Online
                    </option>

                    <option value="blended">
                        Blended Learning
                    </option>

                    <option value="other">
                        Other Appropriate Method
                    </option>

                </select>

            </div>

            <!-- Proposed Offering Period -->

            <div class="col-md-6">

                <label for="proposed_offering_period"
                       class="form-label">

                    Proposed Offering Period
                    <span class="required-mark">*</span>

                </label>

                <input type="text"
                       name="proposed_offering_period"
                       id="proposed_offering_period"
                       class="form-control"
                       maxlength="255"
                       placeholder="e.g. January - March 2027"
                       required>

                <div class="form-text">

                    Specify the proposed period
                    for offering the Micro-Credential.

                </div>

            </div>

            <!-- Proposed Total SLT -->

            <div class="col-md-6">

                <label for="total_slt"
                       class="form-label">

                    Proposed Total SLT
                    <span class="required-mark">*</span>

                </label>

                <div class="input-group">

                    <input type="number"
                           name="total_slt"
                           id="total_slt"
                           class="form-control"
                           min="0.01"
                           max="999999.99"
                           step="0.01"
                           placeholder="0.00"
                           required>

                    <span class="input-group-text">
                        Hours
                    </span>

                </div>

                <div class="form-text">

                    Include all proposed learning
                    activities and assessment hours.

                </div>

            </div>

        </div>

        <!-- Form Actions -->

        <div class="application-form-actions">

            <a href="{{ route('developer.applications.select-category') }}"
               class="btn btn-outline-secondary">

                <i class="bi bi-arrow-left me-2"></i>

                Back

            </a>

        </div>

    </div>

</section>

@include('developer.applications.sections.learning-design')

@endsection

@push('scripts')

<script src="{{ asset('js/application-form.js') }}"
        defer></script>

<script src="{{ asset('js/learning-content.js') }}"
        defer></script>

@endpush
