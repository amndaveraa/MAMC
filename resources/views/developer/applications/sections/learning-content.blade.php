<!-- Learning Content -->

<hr class="my-4">

<div id="learningContentComponent">

    <!-- Component Heading -->

    <div class="d-flex align-items-center
                justify-content-between
                flex-wrap gap-2 mb-3">

        <h3 class="learning-component-title mb-0">
            Learning Content
        </h3>

        <span id="learningTopicCount"
              class="learning-outcome-count">
            1 topic
        </span>

    </div>

    <p class="learning-component-description">

        Specify the learning topics and content
        covered in the Micro-Credential.

    </p>

    <p class="form-text mb-4">

        Learning content must be relevant,
        current and aligned with the intended
        learning outcomes.

    </p>

    <!-- Dynamic Learning Topics -->

    <div id="learningContentsContainer"
         class="learning-outcomes-container">

    </div>

    <!-- Learning Topic Template -->

    <template id="learningContentTemplate">

        <div class="learning-outcome-item
                    learning-content-item">

            <!-- Topic Header -->

            <div class="learning-outcome-header">

                <span class="learning-outcome-code"
                      data-topic-number>

                    Topic 1

                </span>

                <button type="button"
                        class="btn btn-remove-outcome"
                        data-remove-topic>

                    <i class="bi bi-trash3 me-1"></i>
                    Remove

                </button>

            </div>

            <!-- Learning Topic -->

            <div class="mb-3">

                <label class="form-label"
                       data-topic-label>

                    Learning Topic
                    <span class="required-mark">*</span>

                </label>

                <input type="text"
                       class="form-control"
                       data-content-field="topic"
                       maxlength="255"
                       placeholder="e.g. Automotive Systems Fundamentals"
                       required>

            </div>

            <!-- Content Description -->

            <div>

                <label class="form-label"
                       data-description-label>

                    Content Description

                </label>

                <textarea
                    class="form-control"
                    data-content-field="description"
                    rows="3"
                    placeholder="Describe the content covered under this topic."></textarea>

            </div>

            <!-- Sort Order -->

            <input type="hidden"
                   data-content-field="sort_order">

        </div>

    </template>

    <!-- Add Learning Topic -->

    <div class="mt-3">

        <button type="button"
                id="addLearningTopic"
                class="btn btn-add-outcome">

            <i class="bi bi-plus-circle me-2"></i>

            Add Learning Topic

        </button>

    </div>

</div>
