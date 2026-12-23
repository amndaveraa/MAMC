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

<nav class="mamc-tab-bar" id="applicationTabs" aria-label="Application sections">
    <button type="button" class="mamc-tab-btn active" data-open-section="proposal" aria-current="step">
        Proposal
    </button>
    <button type="button" class="mamc-tab-btn" data-open-section="learning-design">
        Learning Design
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