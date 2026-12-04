export function initSurveyBuilder() {
    const builder = document.querySelector('[data-survey-builder]');
    if (builder) {
        const list = builder.querySelector('[data-questions-list]');
        const template = builder.querySelector('[data-question-template]');
        const addBtn = builder.querySelector('[data-add-question]');

        const syncQuestionType = (card) => {
            const select = card.querySelector('[data-question-type]');
            const optionsGroup = card.querySelector('[data-options-group]');
            const ratingGroup = card.querySelector('[data-rating-group]');
            if (!select) {
                return;
            }
            const val = select.value;
            const needsOptions = val === 'single_choice' || val === 'multiple_choice';
            const isRating = val === 'rating_scale';

            if (optionsGroup) {
                optionsGroup.hidden = !needsOptions;
            }
            if (ratingGroup) {
                ratingGroup.hidden = !isRating;
            }
        };

        const bindCard = (card) => {
            syncQuestionType(card);
            card.querySelector('[data-question-type]')?.addEventListener('change', () => syncQuestionType(card));
            card.querySelector('[data-remove-question]')?.addEventListener('click', () => {
                card.remove();
            });
        };

        list?.querySelectorAll('[data-question-card]').forEach(bindCard);

        addBtn?.addEventListener('click', () => {
            if (!list || !template) {
                return;
            }
            const nextIndex = Number.parseInt(list.dataset.nextIndex ?? String(list.children.length), 10);
            list.dataset.nextIndex = String(nextIndex + 1);

            const html = template.innerHTML.replaceAll('__INDEX__', String(nextIndex));
            const wrapper = document.createElement('div');
            wrapper.innerHTML = html.trim();
            const card = wrapper.firstElementChild;
            if (card) {
                list.appendChild(card);
                bindCard(card);
            }
        });
    }

    // Rejection reason conditional requirement in Admin Laporan triage
    const statusSelect = document.querySelector('[data-report-status-select]');
    const reasonWrap = document.querySelector('[data-rejection-reason-wrap]');
    if (statusSelect && reasonWrap) {
        const syncReason = () => {
            const isRejected = statusSelect.value === 'ditolak';
            reasonWrap.hidden = !isRejected;
            const textarea = reasonWrap.querySelector('textarea');
            if (textarea) {
                textarea.required = isRejected;
            }
        };
        syncReason();
        statusSelect.addEventListener('change', syncReason);
    }
}
