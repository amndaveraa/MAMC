document.addEventListener('DOMContentLoaded', function () {

    /* =====================================
       Learning Content Elements
       ===================================== */

    const contentsContainer =
        document.getElementById(
            'learningContentsContainer'
        );

    const contentTemplate =
        document.getElementById(
            'learningContentTemplate'
        );

    const addTopicButton =
        document.getElementById(
            'addLearningTopic'
        );

    const topicCount =
        document.getElementById(
            'learningTopicCount'
        );

    let nextTopicId = 1;

    if (
        !contentsContainer ||
        !contentTemplate ||
        !addTopicButton ||
        !topicCount
    ) {
        return;
    }


    /* =====================================
       Update Learning Topic Numbering
       ===================================== */

    function updateTopicNumbering() {

        const topics =
            contentsContainer.querySelectorAll(
                '.learning-content-item'
            );

        topics.forEach(function (topic, index) {

            const number = index + 1;

            const stableId = topic.dataset.topicId;

            const topicNumber =
                topic.querySelector(
                    '[data-topic-number]'
                );

            const topicInput =
                topic.querySelector(
                    '[data-content-field="topic"]'
                );

            const descriptionInput =
                topic.querySelector(
                    '[data-content-field="description"]'
                );

            const sortOrderInput =
                topic.querySelector(
                    '[data-content-field="sort_order"]'
                );

            const topicLabel =
                topic.querySelector(
                    '[data-topic-label]'
                );

            const descriptionLabel =
                topic.querySelector(
                    '[data-description-label]'
                );

            const removeButton =
                topic.querySelector(
                    '[data-remove-topic]'
                );


            /* Display Topic Number */

            topicNumber.textContent =
                'Topic ' + number;


            /* Learning Topic Input */

            topicInput.name =
                `learning_contents[${index}][topic]`;

            topicInput.id =
                'learning_topic_' + stableId;

            topicLabel.htmlFor =
                topicInput.id;


            /* Content Description Input */

            descriptionInput.name =
                `learning_contents[${index}][description]`;

            descriptionInput.id =
                'learning_content_description_' + stableId;

            descriptionLabel.htmlFor =
                descriptionInput.id;


            /* Sort Order */

            sortOrderInput.name =
                `learning_contents[${index}][sort_order]`;

            sortOrderInput.value =
                number;


            /* Remove Button */

            removeButton.disabled =
                topics.length === 1;

            removeButton.setAttribute(
                'aria-label',
                'Remove Topic ' + number
            );

        });


        /* Update Topic Counter */

        const total = topics.length;

        topicCount.textContent =
            total + (total === 1 ? ' topic' : ' topics');

    }


    /* =====================================
       Add Learning Topic
       ===================================== */

    function addLearningTopic(focusNewField = false) {

        const newContent =
            contentTemplate.content.cloneNode(true);

        const topicItem =
            newContent.querySelector(
                '.learning-content-item'
            );

        const topicInput =
            newContent.querySelector(
                '[data-content-field="topic"]'
            );

        topicItem.dataset.topicId =
            String(nextTopicId++);

        contentsContainer.appendChild(newContent);

        updateTopicNumbering();

        if (focusNewField) {

            topicInput.focus();

        }

    }


    /* =====================================
       Add Topic Button Event
       ===================================== */

    addTopicButton.addEventListener(
        'click',
        function () {

            addLearningTopic(true);

        }
    );


    /* =====================================
       Remove Learning Topic
       ===================================== */

    contentsContainer.addEventListener(
        'click',
        function (event) {

            const removeButton =
                event.target.closest(
                    '[data-remove-topic]'
                );

            if (!removeButton) {
                return;
            }

            const topics =
                contentsContainer.querySelectorAll(
                    '.learning-content-item'
                );

            if (topics.length <= 1) {
                return;
            }

            const topicItem =
                removeButton.closest(
                    '.learning-content-item'
                );

            if (!topicItem) {
                return;
            }

            const topicInput =
                topicItem.querySelector(
                    '[data-content-field="topic"]'
                );

            const descriptionInput =
                topicItem.querySelector(
                    '[data-content-field="description"]'
                );

            const hasInformation =
                topicInput.value.trim() !== '' ||
                descriptionInput.value.trim() !== '';

            if (hasInformation) {

                const confirmed = window.confirm(
                    'Remove this learning topic?'
                );

                if (!confirmed) {
                    return;
                }

            }

            topicItem.remove();

            updateTopicNumbering();

        }
    );


    /* =====================================
       Initialise Learning Content
       ===================================== */

    addLearningTopic();

});
