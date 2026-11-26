document.addEventListener('DOMContentLoaded', function () {

    /* =====================================
       Application Section Navigation
       ===================================== */

    const sections = {
        proposal: document.getElementById(
            'proposalSection'
        ),

        'learning-design': document.getElementById(
            'learningDesignSection'
        )
    };

    const tabs = document.querySelectorAll(
        '[data-application-tab]'
    );

    function openSection(sectionName) {

        if (!sections[sectionName]) {
            return;
        }

        Object.entries(sections).forEach(
            function ([name, section]) {

                if (section) {
                    section.hidden = name !== sectionName;
                }

            }
        );

        tabs.forEach(function (tab) {

            const isActive =
                tab.dataset.applicationTab === sectionName;

            tab.classList.toggle('active', isActive);

            if (isActive) {

                tab.setAttribute(
                    'aria-current',
                    'step'
                );

            } else {

                tab.removeAttribute('aria-current');

            }

        });

    }

    tabs.forEach(function (tab) {

        tab.addEventListener('click', function () {

            openSection(
                tab.dataset.applicationTab
            );

        });

    });

    document.querySelectorAll(
        '[data-open-section]'
    ).forEach(function (button) {

        button.addEventListener('click', function () {

            openSection(
                button.dataset.openSection
            );

        });

    });


    /* =====================================
       Learning Outcomes
       ===================================== */

    const outcomesContainer =
        document.getElementById(
            'learningOutcomesContainer'
        );

    const outcomeTemplate =
        document.getElementById(
            'learningOutcomeTemplate'
        );

    const addOutcomeButton =
        document.getElementById(
            'addLearningOutcome'
        );

    const outcomeCount =
        document.getElementById(
            'learningOutcomeCount'
        );

    if (
        !outcomesContainer ||
        !outcomeTemplate ||
        !addOutcomeButton ||
        !outcomeCount
    ) {
        return;
    }


    /* =====================================
       Update Learning Outcome Numbering
       ===================================== */

    function updateOutcomeNumbering() {

        const outcomes =
            outcomesContainer.querySelectorAll(
                '.learning-outcome-item'
            );

        outcomes.forEach(function (outcome, index) {

            const number = index + 1;

            const outcomeCode = 'LO' + number;

            const descriptionId =
                'learning_outcome_description_' + number;

            const codeLabel =
                outcome.querySelector(
                    '.learning-outcome-code'
                );

            const codeInput =
                outcome.querySelector(
                    '[data-field="outcome_code"]'
                );

            const descriptionInput =
                outcome.querySelector(
                    '[data-field="description"]'
                );

            const sortOrderInput =
                outcome.querySelector(
                    '[data-field="sort_order"]'
                );

            const descriptionLabel =
                outcome.querySelector(
                    '[data-outcome-label]'
                );

            const removeButton =
                outcome.querySelector(
                    '[data-remove-outcome]'
                );

            codeLabel.textContent = outcomeCode;

            codeInput.name =
                `learning_outcomes[${index}][outcome_code]`;

            codeInput.value = outcomeCode;

            descriptionInput.name =
                `learning_outcomes[${index}][description]`;

            descriptionInput.id = descriptionId;

            descriptionLabel.htmlFor = descriptionId;

            sortOrderInput.name =
                `learning_outcomes[${index}][sort_order]`;

            sortOrderInput.value = number;

            removeButton.disabled =
                outcomes.length === 1;

            removeButton.setAttribute(
                'aria-label',
                'Remove ' + outcomeCode
            );

        });

        const total = outcomes.length;

        outcomeCount.textContent =
            total + (total === 1 ? ' outcome' : ' outcomes');

    }


    /* =====================================
       Add Learning Outcome
       ===================================== */

    function addLearningOutcome(focusNewField = false) {

        const newOutcome =
            outcomeTemplate.content.cloneNode(true);

        const descriptionInput =
            newOutcome.querySelector(
                '[data-field="description"]'
            );

        outcomesContainer.appendChild(newOutcome);

        updateOutcomeNumbering();

        if (focusNewField) {

            descriptionInput.focus();

        }

    }

    addOutcomeButton.addEventListener(
        'click',
        function () {

            addLearningOutcome(true);

        }
    );


    /* =====================================
       Remove Learning Outcome
       ===================================== */

    outcomesContainer.addEventListener(
        'click',
        function (event) {

            const removeButton =
                event.target.closest(
                    '[data-remove-outcome]'
                );

            if (!removeButton) {
                return;
            }

            const outcomes =
                outcomesContainer.querySelectorAll(
                    '.learning-outcome-item'
                );

            if (outcomes.length <= 1) {
                return;
            }

            const outcomeItem =
                removeButton.closest(
                    '.learning-outcome-item'
                );

            if (!outcomeItem) {
                return;
            }

            const description =
                outcomeItem.querySelector(
                    '[data-field="description"]'
                );

            if (description.value.trim() !== '') {

                const confirmed = window.confirm(
                    'Remove this learning outcome?'
                );

                if (!confirmed) {
                    return;
                }

            }

            outcomeItem.remove();

            updateOutcomeNumbering();

        }
    );


    /* =====================================
       Initialise Application Form
       ===================================== */

    addLearningOutcome();

    openSection('proposal');

});
