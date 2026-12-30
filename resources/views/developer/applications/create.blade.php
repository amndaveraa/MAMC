@extends('layouts.app')

@section('content')
@php
    $isUmc = $microCredentialType->code === 'UMC';
    $application = null;
    $readOnly = false;
    $oldCredentials = (array) old('credential_types', $isUmc ? [] : ['digital_credential']);
    $oldAchievement = old('credential_achievement_level', $isUmc ? '' : 'entire_micro_credential');
    $selectedEvidence = (array) old('need_evidence', []);
    $isMaterial = (bool) old('is_material_change', false);
    $affected = (array) old('affected_components', []);
@endphp

@push('styles')
<style>
.mamc-tab-bar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 0.5rem;
    background: #ffffff;
    border: 1px solid #e5e9f2;
    border-radius: 0.75rem;
    padding: 0.5rem;
    margin-bottom: 1.5rem;
    box-shadow: 0 1px 3px rgba(16, 42, 84, 0.04);
    overflow-x: auto;
}
.mamc-tab-btn {
    flex: 1 1 0;
    border: none;
    background: transparent;
    color: #1e3a5f;
    font-weight: 600;
    font-size: 0.95rem;
    padding: 0.75rem 1.25rem;
    border-radius: 0.5rem;
    white-space: nowrap;
    cursor: pointer;
    transition: background-color 0.15s ease, color 0.15s ease;
}
.mamc-tab-btn:hover { background: #f1f5f9; }
.mamc-tab-btn.active { background: #17407a; color: #ffffff; }
</style>
@endpush

<div class="container py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h1 class="h3 mb-1">New {{ $microCredentialType->code }} Application</h1>
            <p class="text-muted mb-0">{{ $microCredentialType->name }}</p>
        </div>
        <a href="{{ route('developer.applications.select-category') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i>Change Category
        </a>
    </div>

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

    <!-- Tab Navigation Bar -->
    <nav class="mamc-tab-bar" data-mc="{{ $microCredentialType->code }}" id="applicationTabs" aria-label="Application sections">
        <button type="button" class="mamc-tab-btn active" data-open-section="proposal" aria-current="step">
            Proposal
        </button>
        <button type="button" class="mamc-tab-btn" data-open-section="credential">
            Credential
        </button>
        @if ($isUmc)
            <button type="button" class="mamc-tab-btn" data-open-section="modules">
                Modules
            </button>
        @endif
        <button type="button" class="mamc-tab-btn" data-open-section="preview">
            Preview
        </button>
    </nav>

    <form id="proposalForm"
          method="POST"
          action="{{ route('developer.applications.store', $microCredentialType->code) }}"
          data-errors="{{ json_encode($errors->keys()) }}"
          data-readonly=""
          novalidate>
        @csrf

        <!-- SECTION 1: Proposal -->
        <section id="proposalSection" class="mamc-card application-form-card">
            <div class="form-section-heading">
                <div>
                    <h2 class="section-title mb-1">Proposal Information</h2>
                    <p class="text-muted mb-0">
                        Complete the basic offering information, basis and justification, and category details.
                    </p>
                </div>
            </div>

            <div class="mb-4 mt-3">
                <label class="form-label fw-semibold d-block">
                    Proposal Status <span class="required-mark">*</span>
                </label>
                <div class="d-flex flex-wrap gap-3">
                    <div class="form-check">
                        <input class="form-check-input"
                               type="radio"
                               name="proposal_status"
                               id="status_new"
                               value="new"
                               @checked(old('proposal_status', 'new') === 'new')
                               required>
                        <label class="form-check-label" for="status_new">New</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input"
                               type="radio"
                               name="proposal_status"
                               id="status_revision"
                               value="revision"
                               @checked(old('proposal_status') === 'revision')>
                        <label class="form-check-label" for="status_revision">Revision</label>
                    </div>
                </div>
            </div>

            <div class="row g-3">
                <div class="col-12">
                    <label class="form-label fw-semibold" for="title">
                        Micro-Credential Title <span class="required-mark">*</span>
                    </label>
                    <input type="text"
                           class="form-control @error('title') is-invalid @enderror"
                           id="title"
                           name="title"
                           value="{{ old('title') }}"
                           required>
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold" for="faculty_or_ptj">
                        Faculty / PTj <span class="required-mark">*</span>
                    </label>
                    <input type="text"
                           class="form-control @error('faculty_or_ptj') is-invalid @enderror"
                           id="faculty_or_ptj"
                           name="faculty_or_ptj"
                           value="{{ old('faculty_or_ptj') }}"
                           required>
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold" for="coordinator_name">
                        Coordinator / Academic Owner <span class="text-danger">*</span>
                    </label>
                    <input type="text"
                           class="form-control"
                           id="coordinator_name"
                           name="coordinator_name"
                           value="{{ old('coordinator_name') }}">
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold" for="discipline">
                        Field / Discipline <span class="text-danger">*</span>
                    </label>
                    <input type="text"
                           class="form-control"
                           id="discipline"
                           name="discipline"
                           value="{{ old('discipline') }}">
                </div>

                <div class="col-md-3">
                    <label class="form-label fw-semibold" for="delivery_mode">
                        Delivery Mode <span class="required-mark">*</span>
                    </label>
                    <select class="form-select @error('delivery_mode') is-invalid @enderror"
                            id="delivery_mode"
                            name="delivery_mode"
                            required>
                        <option value="">Select mode</option>
                        @foreach ([
                            'face_to_face' => 'Face-to-Face',
                            'online' => 'Online',
                            'blended' => 'Blended',
                            'other' => 'Other',
                        ] as $val => $label)
                            <option value="{{ $val }}" @selected(old('delivery_mode') === $val)>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-3">
                    <label class="form-label fw-semibold" for="total_slt">
                        Total SLT (hours) <span class="required-mark">*</span>
                    </label>
                    <input type="number"
                           step="0.5"
                           min="0.5"
                           class="form-control @error('total_slt') is-invalid @enderror"
                           id="total_slt"
                           name="total_slt"
                           value="{{ old('total_slt') }}"
                           required>
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold" for="delivery_language">
                        Delivery Language
                    </label>
                    <input type="text"
                           class="form-control"
                           id="delivery_language"
                           name="delivery_language"
                           placeholder="e.g., English"
                           value="{{ old('delivery_language') }}">
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold" for="proposed_offering_period">
                        Proposed Offering Period
                    </label>
                    <input type="text"
                           class="form-control"
                           id="proposed_offering_period"
                           name="proposed_offering_period"
                           placeholder="e.g., Semester 1 2026/2027"
                           value="{{ old('proposed_offering_period') }}">
                </div>

                <div class="col-12">
                    <label class="form-label fw-semibold" for="target_group">
                        Target Group <span class="required-mark">*</span>
                    </label>
                    <textarea class="form-control @error('target_group') is-invalid @enderror"
                              id="target_group"
                              name="target_group"
                              rows="2"
                              required>{{ old('target_group') }}</textarea>
                </div>

                <div class="col-12">
                    <label class="form-label fw-semibold" for="justification">
                        Need / Problem to Address <span class="required-mark">*</span>
                    </label>
                    <textarea class="form-control @error('justification') is-invalid @enderror"
                              id="justification"
                              name="justification"
                              rows="3"
                              placeholder="State the learning, industry, profession, community, or competency development need..."
                              required>{{ old('justification') }}</textarea>
                </div>

                <div class="col-12">
                    <label class="form-label fw-semibold d-block">Evidence of Need</label>
                    <div class="row g-2 p-3 border rounded bg-light">
                        @foreach ([
                            'industry_analysis' => 'Industry / Employer Analysis',
                            'participant_feedback' => 'Participant Feedback',
                            'program_requirement' => 'Program Requirement',
                            'professional_standard' => 'Professional Standard',
                            'technology_change' => 'Technological Change',
                        ] as $key => $label)
                            <div class="col-md-4">
                                <div class="form-check">
                                    <input class="form-check-input"
                                           type="checkbox"
                                           name="need_evidence[]"
                                           id="evidence_{{ $key }}"
                                           value="{{ $key }}"
                                           @checked(in_array($key, $selectedEvidence, true))>
                                    <label class="form-check-label" for="evidence_{{ $key }}">{{ $label }}</label>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <span class="form-text">Save as draft first to attach supporting documents.</span>
                </div>

                <div class="col-12">
                    <label class="form-label fw-semibold" for="added_value">
                        Added Value of Offering
                    </label>
                    <textarea class="form-control"
                              id="added_value"
                              name="added_value"
                              rows="2"
                              placeholder="Explain the difference or added value compared to existing courses/programs/training...">{{ old('added_value') }}</textarea>
                </div>

                <div class="col-12">
                    <label class="form-label fw-semibold" for="category_justification">
                        Category Justification
                    </label>
                    <textarea class="form-control"
                              id="category_justification"
                              name="category_justification"
                              rows="2"
                              placeholder="Explain why this offering qualifies as {{ $microCredentialType->code }}...">{{ old('category_justification') }}</textarea>
                </div>
            </div>

            <div class="application-form-actions d-flex flex-wrap justify-content-between gap-2 mt-4">
                <a href="{{ route('developer.applications.select-category') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left me-2"></i>Back
                </a>
                <button type="button" class="btn btn-primary" data-open-section="credential">
                    Continue to Credential <i class="bi bi-arrow-right ms-2"></i>
                </button>
            </div>
        </section>

        <!-- SECTION 2: Credential and Recognition -->
        <section id="credentialSection"
                 class="mamc-card application-form-card"
                 data-category="{{ $microCredentialType->code }}"
                 hidden>
            <div class="form-section-heading">
                <div>
                    <h2 class="section-title mb-1">Credential and Recognition</h2>
                    <p class="text-muted mb-0">
                        Specify the proposed form of recognition and the achievement level for
                        <strong>{{ $microCredentialType->code }}</strong>.
                    </p>
                </div>
            </div>

            <fieldset class="mb-4 mt-3">
                <legend class="form-label fw-semibold">
                    Credential Awarded <span class="required-mark">*</span>
                </legend>

                @if ($isUmc)
                    @foreach ([
                        'digital_badge' => ['Digital Badge', 'Evidence of achievement for an individual module or learning unit.'],
                        'certificate' => ['Certificate', 'Evidence of completion of the entire Micro-Credential.'],
                    ] as $value => $item)
                        <div class="form-check mb-3 p-3 border rounded bg-light">
                            <input class="form-check-input ms-0 me-2 credential-type-checkbox"
                                   type="checkbox"
                                   name="credential_types[]"
                                   id="credential_{{ $value }}"
                                   value="{{ $value }}"
                                   @checked(in_array($value, $oldCredentials, true))>
                            <label class="form-check-label" for="credential_{{ $value }}">
                                <strong>{{ $item[0] }}</strong><br>
                                <span class="text-muted small">{{ $item[1] }}</span>
                            </label>
                        </div>
                    @endforeach
                @else
                    <div class="form-check mb-2 p-3 border rounded bg-light">
                        <input type="hidden" name="credential_types[]" value="digital_credential">
                        <input class="form-check-input ms-0 me-2"
                               type="checkbox"
                               id="credential_digital_credential"
                               checked
                               disabled>
                        <label class="form-check-label" for="credential_digital_credential">
                            <strong>Digital Credential</strong><br>
                            <span class="text-muted small">
                                Automatically assigned for {{ $microCredentialType->code }}.
                            </span>
                        </label>
                    </div>
                @endif
            </fieldset>

            <div class="mb-4">
                <label class="form-label fw-semibold" for="credential_achievement_level">
                    Achievement Level <span class="required-mark">*</span>
                </label>

                @if ($isUmc)
                    <select class="form-select @error('credential_achievement_level') is-invalid @enderror"
                            id="credential_achievement_level"
                            name="credential_achievement_level">
                        <option value="" @selected($oldAchievement === '')>Select achievement level</option>
                        <option value="learning_module" @selected($oldAchievement === 'learning_module')>
                            Module / Learning Unit
                        </option>
                        <option value="entire_micro_credential" @selected($oldAchievement === 'entire_micro_credential')>
                            Entire Micro-Credential
                        </option>
                    </select>
                    <div class="form-text" id="achievementLevelHint">
                        Digital Badge applies to Module / Learning Unit; Certificate applies to Entire Micro-Credential.
                    </div>
                @else
                    <input type="hidden" name="credential_achievement_level" value="entire_micro_credential">
                    <input type="text"
                           id="credential_achievement_level"
                           class="form-control"
                           value="Entire Micro-Credential"
                           readonly>
                @endif
            </div>

            <div class="application-form-actions d-flex flex-wrap justify-content-between gap-2">
                <button type="button" class="btn btn-outline-secondary" data-open-section="proposal">
                    <i class="bi bi-arrow-left me-2"></i>Back to Proposal
                </button>
                <button type="button"
                        class="btn btn-primary"
                        data-open-section="{{ $isUmc ? 'modules' : 'preview' }}">
                    Continue to {{ $isUmc ? 'Modules' : 'Preview' }}
                    <i class="bi bi-arrow-right ms-2"></i>
                </button>
            </div>
        </section>

        <!-- SECTION 3: Modules (UMC Only) -->
        @if ($isUmc)
            <section id="modulesSection" class="mamc-card application-form-card" hidden>
                <div class="form-section-heading">
                    <div>
                        <h2 class="section-title mb-1">Additional Information for UMC: Modules</h2>
                        <p class="text-muted mb-0">
                            Parent course and unbundling details for this Unbundled Micro-Credential.
                        </p>
                    </div>
                </div>

                <div class="row g-3 mt-2">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold" for="parent_program">Parent Program <span class="required-mark">*</span></label>
                        <input type="text" class="form-control" id="parent_program" name="parent_program"
                               value="{{ old('parent_program') }}">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold" for="parent_course_code_name">Parent Course Code &amp; Name <span class="required-mark">*</span></label>
                        <input type="text" class="form-control" id="parent_course_code_name" name="parent_course_code_name"
                               value="{{ old('parent_course_code_name') }}">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold" for="program_accreditation_status">Program Accreditation Status <span class="required-mark">*</span></label>
                        <input type="text" class="form-control" id="program_accreditation_status" name="program_accreditation_status"
                               value="{{ old('program_accreditation_status') }}">
                    </div>

                    <div class="col-md-3">
                        <label class="form-label fw-semibold" for="parent_course_credit">Parent Course Credit <span class="required-mark">*</span></label>
                        <input type="number" step="0.5" min="0.5" class="form-control" id="parent_course_credit" name="parent_course_credit"
                               value="{{ old('parent_course_credit') }}">
                    </div>

                    <div class="col-md-3">
                        <label class="form-label fw-semibold" for="parent_course_slt">Total Parent Course SLT (hrs) <span class="required-mark">*</span></label>
                        <input type="number" step="0.5" min="1" class="form-control" id="parent_course_slt" name="parent_course_slt"
                               value="{{ old('parent_course_slt') }}">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold" for="unbundling_model">Unbundling Model <span class="required-mark">*</span></label>
                        <select class="form-select" id="unbundling_model" name="unbundling_model">
                            <option value="">Select model</option>
                            @foreach ([
                                'credit_based' => 'Credit-Based',
                                'topic_based' => 'Topic-Based',
                                'separate_learning_assessment' => 'Separate Learning and Assessment',
                            ] as $val => $label)
                                <option value="{{ $val }}" @selected(old('unbundling_model') === $val)>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold" for="module_count">Number of UMC Modules <span class="required-mark">*</span></label>
                        <input type="number" min="1" class="form-control" id="module_count" name="module_count"
                               value="{{ old('module_count') }}">
                    </div>

                    <div class="col-12">
                        <div class="form-check p-3 border rounded bg-light">
                            <input class="form-check-input ms-0 me-2"
                                   type="checkbox"
                                   id="slt_alignment_confirmed"
                                   name="slt_alignment_confirmed"
                                   value="1"
                                   @checked(old('slt_alignment_confirmed'))>
                            <label class="form-check-label" for="slt_alignment_confirmed">
                                <strong>Total SLT Confirmation <span class="required-mark">*</span>:</strong>
                                I confirm that the total SLT of all modules aligns with the parent course.
                            </label>
                        </div>
                    </div>
                </div>

                <div class="application-form-actions d-flex flex-wrap justify-content-between gap-2 mt-4">
                    <button type="button" class="btn btn-outline-secondary" data-open-section="credential">
                        <i class="bi bi-arrow-left me-2"></i>Back to Credential
                    </button>
                    <button type="button" class="btn btn-primary" data-open-section="preview">
                        Continue to Preview <i class="bi bi-arrow-right ms-2"></i>
                    </button>
                </div>
            </section>
        @endif

        <!-- SECTION 4: Preview & Version Control -->
        <section id="previewSection" class="mamc-card application-form-card" hidden>
            <div class="form-section-heading">
                <div>
                    <h2 class="section-title mb-1">Academic/Technical Review &amp; Version Control</h2>
                    <p class="text-muted mb-0">
                        Review summary and document control before saving as a draft or submitting.
                    </p>
                </div>
            </div>

            <div class="card mb-4 mt-3">
                <div class="card-header fw-semibold">Proposal Summary</div>
                <div class="card-body">
                    <dl class="row mb-0" id="reviewSummaryList">
                        <dt class="col-sm-4">Proposal Status</dt>
                        <dd class="col-sm-8" data-summary="proposal_status">—</dd>

                        <dt class="col-sm-4">Title</dt>
                        <dd class="col-sm-8" data-summary="title">—</dd>

                        <dt class="col-sm-4">Faculty / PTj</dt>
                        <dd class="col-sm-8" data-summary="faculty_or_ptj">—</dd>

                        <dt class="col-sm-4">Delivery Mode / SLT</dt>
                        <dd class="col-sm-8" data-summary="delivery_slt">—</dd>

                        <dt class="col-sm-4">Credential Awarded</dt>
                        <dd class="col-sm-8" data-summary="credentials">—</dd>

                        @if ($isUmc)
                            <dt class="col-sm-4">Parent Course</dt>
                            <dd class="col-sm-8" data-summary="parent_course">—</dd>

                            <dt class="col-sm-4">Unbundling Model / Modules</dt>
                            <dd class="col-sm-8" data-summary="unbundling">—</dd>
                        @endif
                    </dl>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-header fw-semibold">Academic / Technical Review</div>
                <div class="card-body">
                    <p class="mb-0 text-muted">
                        Upon submission, this proposal will be routed to <strong>CODL</strong> for Academic / Technical Review.
                    </p>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-header fw-semibold">Document Control and Changes</div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold" for="version_number">Document Number / Version</label>
                            <input type="text"
                                   class="form-control"
                                   id="version_number"
                                   name="version_number"
                                   value="{{ old('version_number', $microCredentialType->code . ' V1') }}"
                                   placeholder="e.g., {{ $microCredentialType->code }} V1, {{ $microCredentialType->code }} V1.1, {{ $microCredentialType->code }} V1.1.1">
                            <div class="form-text">
                                Examples: <code>UMC V1</code>, <code>UMC V1.1</code>, <code>UMC V1.1.1</code>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold" for="effective_date">Effective Date</label>
                            <input type="date"
                                   class="form-control"
                                   id="effective_date"
                                   name="effective_date"
                                   value="{{ old('effective_date') }}">
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-semibold" for="change_summary">Summary of Changes</label>
                            <textarea class="form-control"
                                      id="change_summary"
                                      name="change_summary"
                                      rows="2"
                                      placeholder="Briefly describe what was changed in this version...">{{ old('change_summary') }}</textarea>
                        </div>

                        <div class="col-12">
                            <div class="form-check form-switch">
                                <input class="form-check-input"
                                       type="checkbox"
                                       role="switch"
                                       id="is_material_change"
                                       name="is_material_change"
                                       value="1"
                                       @checked($isMaterial)>
                                <label class="form-check-label fw-semibold" for="is_material_change">
                                    Significant / Material Change?
                                </label>
                            </div>
                        </div>

                        <div class="col-12" id="materialChangeFields" @if(! $isMaterial) hidden @endif>
                            <div class="p-3 border rounded bg-light">
                                <label class="form-label fw-semibold d-block">If Yes, Affected Components:</label>
                                <div class="row g-2 mb-3">
                                    @foreach ([
                                        'learning_outcomes' => 'Learning Outcomes',
                                        'slt_credit' => 'SLT / Credit',
                                        'assessment' => 'Assessment',
                                        'core_content' => 'Core Content',
                                        'delivery_mode' => 'Delivery Mode',
                                        'qv_mqf' => 'QV / MQF Level',
                                        'credential' => 'Credential',
                                        'other' => 'Other',
                                    ] as $key => $label)
                                        <div class="col-6 col-md-4">
                                            <div class="form-check">
                                                <input class="form-check-input"
                                                       type="checkbox"
                                                       name="affected_components[]"
                                                       id="comp_{{ $key }}"
                                                       value="{{ $key }}"
                                                       @checked(in_array($key, $affected, true))>
                                                <label class="form-check-label" for="comp_{{ $key }}">{{ $label }}</label>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>

                                <div class="mb-3" id="affectedComponentsOtherWrapper" @if(! in_array('other', $affected, true)) hidden @endif>
                                    <label class="form-label fw-semibold" for="affected_components_other">Other:</label>
                                    <input type="text"
                                           class="form-control"
                                           id="affected_components_other"
                                           name="affected_components_other"
                                           placeholder="Specify other affected component..."
                                           value="{{ old('affected_components_other') }}">
                                </div>

                                <label class="form-label fw-semibold" for="follow_up_action">Follow-up Action</label>
                                <select class="form-select" id="follow_up_action" name="follow_up_action">
                                    <option value="">Select action</option>
                                    <option value="internal_review" @selected(old('follow_up_action') === 'internal_review')>
                                        Internal Review
                                    </option>
                                    <option value="re_approval" @selected(old('follow_up_action') === 're_approval')>
                                        Re-approval
                                    </option>
                                    <option value="re_qv" @selected(old('follow_up_action') === 're_qv')>
                                        Re-review / Re-QV (if applicable)
                                    </option>
                                    <option value="other" @selected(old('follow_up_action') === 'other')>
                                        Other
                                    </option>
                                </select>

                                <div class="mt-3" id="followUpOtherWrapper" @if(old('follow_up_action') !== 'other') hidden @endif>
                                    <label class="form-label fw-semibold" for="follow_up_action_other">Other:</label>
                                    <input type="text"
                                           class="form-control"
                                           id="follow_up_action_other"
                                           name="follow_up_action_other"
                                           placeholder="Specify other follow-up action..."
                                           value="{{ old('follow_up_action_other') }}">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="application-form-actions d-flex flex-wrap justify-content-between gap-2">
                <button type="button"
                        class="btn btn-outline-secondary"
                        data-open-section="{{ $isUmc ? 'modules' : 'credential' }}">
                    <i class="bi bi-arrow-left me-2"></i>Back
                </button>
                <div class="d-flex flex-wrap gap-2">
                    <button type="submit"
                            name="submit_action"
                            value="draft"
                            class="btn btn-warning text-dark fw-semibold">
                        <i class="bi bi-save me-2"></i>Save as Draft
                    </button>
                    <button type="submit"
                            name="submit_action"
                            value="submit"
                            class="btn btn-success fw-semibold"
                            onclick="return confirm('Submit this application to CODL for Academic / Technical Review?');">
                        <i class="bi bi-send me-2"></i>Submit
                    </button>
                </div>
            </div>
        </section>
    </form>
</div>
@endsection

@push('scripts')
    <script src="{{ asset('js/application-form.js') }}"></script>
@endpush