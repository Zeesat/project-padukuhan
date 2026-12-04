export function initConfirmDialogs() {
    const dialog = document.querySelector('[data-confirm-dialog]');
    const titleEl = dialog?.querySelector('[data-confirm-title]');
    const messageEl = dialog?.querySelector('[data-confirm-message]');
    const acceptBtn = dialog?.querySelector('[data-confirm-accept]');
    const cancelBtn = dialog?.querySelector('[data-confirm-cancel]');

    let pendingForm = null;

    document.addEventListener('submit', (event) => {
        const form = event.target;
        if (!(form instanceof HTMLFormElement) || !form.dataset.confirm) {
            return;
        }

        if (form.dataset.confirmed === 'true') {
            delete form.dataset.confirmed;
            return;
        }

        event.preventDefault();

        if (!dialog || typeof dialog.showModal !== 'function') {
            if (window.confirm(form.dataset.confirm)) {
                form.dataset.confirmed = 'true';
                form.submit();
            }
            return;
        }

        pendingForm = form;
        if (titleEl) {
            titleEl.textContent = form.dataset.confirmTitle || 'Konfirmasi Tindakan';
        }
        if (messageEl) {
            messageEl.textContent = form.dataset.confirm;
        }
        dialog.showModal();
    });

    acceptBtn?.addEventListener('click', () => {
        dialog?.close();
        if (pendingForm) {
            const target = pendingForm;
            pendingForm = null;
            target.dataset.confirmed = 'true';
            target.submit();
        }
    });

    cancelBtn?.addEventListener('click', () => {
        pendingForm = null;
        dialog?.close();
    });

    dialog?.addEventListener('cancel', () => {
        pendingForm = null;
    });
}
