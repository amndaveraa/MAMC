@php
    // This partial is also included by the proposal form, where no step
    // route parameter exists. Provide a safe default for either entry point.
    $step = $step ?? request()->route('step') ?? 'outcomes';
@endphp

<section
    id="learningDesignSection"
    class="mamc-card application-form-card"
    hidden>

    <!-- Section Heading -->
    <div class="form-section-heading">
        <h2 class="section-title mb-1">
            Learning Design
        </h2>
        <p class="text-muted mb-0">
            Define the academic components of the proposed Micro-Credential.
        </p>
    </div>

    <p class="required-note mt-3">
        Fields marked with
        <span class="required-mark">*</span>
        are required.
    </p>

    <hr class="my-4">

    <!-- Learning Outcomes Heading -->
    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
        <h3 class="learning-component-title mb-0">
            Learning Outcomes
        </h3>

        <span id="learningOutcomeCount" class="learning-outcome-count">
            1 outcome
        </span>
    </div>

    <p class="learning-component-description">
        Describe the knowledge, skills and competencies that participants are expected to achieve upon completing the Micro-Credential.
    </p>

    <p class="form-text mb-4">
        Learning outcomes must be clear, specific, achievable and measurable.
    </p>

    <!-- Dynamic Learning Outcomes -->
    <div id="learningOutcomesContainer" class="learning-outcomes-container">
        <!-- Learning outcome rows are added using JavaScript. -->
    </div>

    <!-- Learning Outcome Template -->
    <template id="learningOutcomeTemplate">
        <div class="learning-outcome-item">
            <div class="learning-outcome-header">
                <span class="learning-outcome-code">LO1</span>

                <button
                    type="button"
                    class="btn btn-remove-outcome"
                    data-remove-outcome>
                    <i class="bi bi-trash3 me-1"></i>
                    Remove
                </button>
            </div>

            <input type="hidden" data-field="outcome_code">

            <label class="form-label" data-outcome-label>
                Learning Outcome Description
                <span class="required-mark">*</span>
            </label>

            <textarea
                class="form-control"
                data-field="description"
                rows="3"
                placeholder="e.g. Explain the fundamental principles of vehicle diagnostic systems."
                required></textarea>

            <input type="hidden" data-field="sort_order">
        </div>
    </template>

    <!-- Add Learning Outcome -->
    <div class="mt-3">
        <button
            type="button"
            id="addLearningOutcome"
            class="btn btn-add-outcome">
            <i class="bi bi-plus-circle me-2"></i>
            Add Learning Outcome
        </button>
    </div>

    @include('developer.applications.sections.learning-content')

    <!-- Form Actions -->
    <div class="application-form-actions d-flex flex-wrap justify-content-between gap-2 mt-4">
        <button
            type="button"
            class="btn btn-outline-secondary"
            data-open-section="proposal">
            <i class="bi bi-arrow-left me-2"></i>
            Back
        </button>

        <button
            type="button"
            class="btn btn-primary"
            data-open-section="credential">
            Continue to Credential
            <i class="bi bi-arrow-right ms-2"></i>
        </button>
    </div>

</section>