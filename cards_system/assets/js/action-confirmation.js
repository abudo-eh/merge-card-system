const actionDialog = document.getElementById('action-confirm-dialog');
const actionMessage = actionDialog?.querySelector('#action-confirm-message');
const continueButton = actionDialog?.querySelector('[data-action-continue]');
const cancelButton = actionDialog?.querySelector('[data-action-cancel]');
const feedbackDialog = document.getElementById('action-feedback-dialog');
let pendingForm = null;

if (feedbackDialog) {
    if (typeof feedbackDialog.showModal === 'function') {
        feedbackDialog.showModal();
    } else {
        feedbackDialog.setAttribute('open', '');
    }
}

document.querySelectorAll('form[data-action-confirmation]').forEach((form) => {
    form.addEventListener('submit', (event) => {
        if (form.dataset.actionConfirmed === 'true') {
            delete form.dataset.actionConfirmed;
            return;
        }

        event.preventDefault();
        if (!actionDialog || !actionMessage || typeof actionDialog.showModal !== 'function') {
            if (!window.confirm(form.dataset.actionConfirmation)) {
                return;
            }
            form.dataset.actionConfirmed = 'true';
            form.requestSubmit();
            return;
        }

        pendingForm = form;
        actionMessage.textContent = form.dataset.actionConfirmation;
        actionDialog.showModal();
    });
});

continueButton?.addEventListener('click', () => {
    if (!pendingForm) {
        return;
    }
    const form = pendingForm;
    pendingForm = null;
    form.dataset.actionConfirmed = 'true';
    actionDialog.close();
    form.requestSubmit();
});

cancelButton?.addEventListener('click', () => {
    pendingForm = null;
    actionDialog.close();
});

actionDialog?.addEventListener('cancel', () => {
    pendingForm = null;
});
