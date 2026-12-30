document.addEventListener('DOMContentLoaded', function () {
    /* =====================================
       Application Section Navigation
       ===================================== */
    const sections = {
        proposal: document.getElementById('proposalSection'),
        'learning-design': document.getElementById('learningDesignSection'),
        credential: document.getElementById('credentialSection'),
        modules: document.getElementById('modulesSection'),
        preview: document.getElementById('previewSection'),
    };

    const tabs = document.querySelectorAll('#applicationTabs [data-open-section]');

    function openSection(sectionName) {
        if (!sections[sectionName]) {
            return;
        }

        Object.entries(sections).forEach(function ([name, section]) {
            if (section) {
                section.hidden = name !== sectionName;
            }
        });

        tabs.forEach(function (tab) {
            const isActive = tab.dataset.openSection === sectionName;
            tab.classList.toggle('active', isActive);

            if (isActive) {
                tab.setAttribute('aria-current', 'step');
            } else {
                tab.removeAttribute('aria-current');
            }
        });

        if (sectionName === 'preview') {
            updatePreviewSummary();
        }

        window.scrollTo({ top: 0, behavior: 'smooth' });
    }

    document.querySelectorAll('[data-open-section]').forEach(function (button) {
        button.addEventListener('click', function () {
            openSection(button.dataset.openSection);
        });
    });

    /* =====================================
       Credential Tab Conditional Sync
       ===================================== */
    const credentialSection = document.getElementById('credentialSection');
    const achievementSelect = document.getElementById('credential_achievement_level');
    const achievementHint = document.getElementById('achievementLevelHint');
    const umcCheckboxes = document.querySelectorAll('.credential-type-checkbox');

    function syncUmcCredentialRules() {
        if (!credentialSection || credentialSection.dataset.category !== 'UMC') {
            return;
        }

        if (!achievementSelect || achievementSelect.tagName !== 'SELECT') {
            return;
        }

        const checkedValues = Array.from(umcCheckboxes)
            .filter(function (cb) { return cb.checked; })
            .map(function (cb) { return cb.value; });

        if (checkedValues.length === 1 && checkedValues[0] === 'digital_badge') {
            achievementSelect.value = 'learning_module';
            if (achievementHint) {
                achievementHint.textContent = 'Digital Badge selected: Achievement Level set to Module / Learning Unit.';
            }
        } else if (checkedValues.length === 1 && checkedValues[0] === 'certificate') {
            achievementSelect.value = 'entire_micro_credential';
            if (achievementHint) {
                achievementHint.textContent = 'Certificate selected: Achievement Level set to Entire Micro-Credential.';
            }
        } else if (checkedValues.length === 2) {
            achievementSelect.value = 'entire_micro_credential';
            if (achievementHint) {
                achievementHint.textContent = 'Both selected: Digital Badges will be recorded per module and Certificate for the Entire Micro-Credential.';
            }
        } else if (achievementHint) {
            achievementHint.textContent = 'Digital Badge applies to Module / Learning Unit; Certificate applies to Entire Micro-Credential.';
        }
    }

    umcCheckboxes.forEach(function (checkbox) {
        checkbox.addEventListener('change', syncUmcCredentialRules);
    });

    /* =====================================
       Live Summary Preview (Preview Tab)
       ===================================== */
    function updatePreviewSummary() {
        const set = function (key, value) {
            const el = document.querySelector('[data-summary="' + key + '"]');
            if (el) {
                el.textContent = value && value.trim() ? value.trim() : '—';
            }
        };

        const statusInput = document.querySelector('input[name="proposal_status"]:checked');
        const statusLabel = statusInput
            ? (statusInput.value === 'new' ? 'New' : 'Revision')
            : '';
        set('proposal_status', statusLabel);

        set('title', document.getElementById('title')?.value || '');
        set('faculty_or_ptj', document.getElementById('faculty_or_ptj')?.value || '');

        const modeEl = document.getElementById('delivery_mode');
        const modeText = modeEl && modeEl.selectedIndex > 0 ? modeEl.options[modeEl.selectedIndex].text : '';
        const sltVal = document.getElementById('total_slt')?.value || '';
        set('delivery_slt', [modeText, sltVal ? sltVal + ' hrs' : ''].filter(Boolean).join(' • '));

        const category = credentialSection?.dataset.category || '';
        if (category === 'UMC') {
            const creds = Array.from(umcCheckboxes)
                .filter(function (cb) { return cb.checked; })
                .map(function (cb) { return cb.value === 'digital_badge' ? 'Digital Badge' : 'Certificate'; });
            set('credentials', creds.join(', '));

            const parentCourse = document.getElementById('parent_course_code_name')?.value || '';
            set('parent_course', parentCourse);

            const modelEl = document.getElementById('unbundling_model');
            const modelText = modelEl && modelEl.selectedIndex > 0 ? modelEl.options[modelEl.selectedIndex].text : '';
            const countVal = document.getElementById('module_count')?.value || '';
            set('unbundling', [modelText, countVal ? countVal + ' module(s)' : ''].filter(Boolean).join(' • '));
        } else {
            set('credentials', 'Digital Credential (Entire Micro-Credential)');
        }
    }

    /* =====================================
       Material Change & "Other" Field Toggles
       ===================================== */
    const materialToggle = document.getElementById('is_material_change');
    const materialFields = document.getElementById('materialChangeFields');

    if (materialToggle && materialFields) {
        const syncMaterialChange = function () {
            materialFields.hidden = !materialToggle.checked;
        };
        materialToggle.addEventListener('change', syncMaterialChange);
        syncMaterialChange();
    }

    const compOtherCheckbox = document.getElementById('comp_other');
    const compOtherWrapper = document.getElementById('affectedComponentsOtherWrapper');

    if (compOtherCheckbox && compOtherWrapper) {
        const syncCompOther = function () {
            compOtherWrapper.hidden = !compOtherCheckbox.checked;
        };
        compOtherCheckbox.addEventListener('change', syncCompOther);
        syncCompOther();
    }

    const followUpSelect = document.getElementById('follow_up_action');
    const followUpOtherWrapper = document.getElementById('followUpOtherWrapper');

    if (followUpSelect && followUpOtherWrapper) {
        const syncFollowUpOther = function () {
            followUpOtherWrapper.hidden = followUpSelect.value !== 'other';
        };
        followUpSelect.addEventListener('change', syncFollowUpOther);
        syncFollowUpOther();
    }

    /* =====================================
       Initialise Application Form
       ===================================== */
    syncUmcCredentialRules();
    openSection('proposal');

    const form = document.getElementById('proposalForm');
    if (form?.dataset.readonly) {
        form.querySelectorAll('input, select, textarea').forEach(function (field) {
            field.disabled = true;
        });
    }
});
// Open the tab holding the first error, and warn before losing unsaved changes.
window.addEventListener('load', function () {
    const form = document.getElementById('proposalForm');
    if (!form || form.dataset.readonly) return;

    const fields = JSON.parse(form.dataset.errors || '[]').flatMap(function (key) {
        const name = key.split('.')[0];
        return Array.from(form.querySelectorAll('[name="' + name + '"], [name="' + name + '[]"]'));
    });
    fields.forEach(function (field) { field.classList.add('is-invalid'); });

    const section = fields[0]?.closest('section');
    if (section) {
        document.querySelector('[data-open-section="' + section.id.replace('Section', '') + '"]')?.click();
        setTimeout(function () { fields[0].scrollIntoView({ block: 'center' }); fields[0].focus(); }, 100);
    }

    let dirty = fields.length > 0;
    form.addEventListener('input', function (event) { dirty = true; event.target.classList.remove('is-invalid'); });
    form.addEventListener('submit', function () { dirty = false; });
    window.addEventListener('beforeunload', function (event) {
        if (dirty) { event.preventDefault(); event.returnValue = ''; }
    });
});
