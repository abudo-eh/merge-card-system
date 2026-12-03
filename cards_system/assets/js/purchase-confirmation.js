document.querySelectorAll('[data-set-today]').forEach((button) => {
    button.addEventListener('click', () => {
        const dateField = button.closest('.date-input-actions')?.querySelector('input[type="date"]');
        if (!dateField) {
            return;
        }

        const today = new Date();
        const localDate = [
            today.getFullYear(),
            String(today.getMonth() + 1).padStart(2, '0'),
            String(today.getDate()).padStart(2, '0'),
        ].join('-');
        dateField.value = localDate;
        dateField.dispatchEvent(new Event('input', { bubbles: true }));
        dateField.dispatchEvent(new Event('change', { bubbles: true }));
    });
});

document.querySelectorAll('form[data-purchase-confirmation]').forEach((form) => {
    const dialog = document.getElementById(form.dataset.purchaseConfirmation);
    if (!dialog || typeof dialog.showModal !== 'function' || typeof dialog.close !== 'function') {
        form.addEventListener('submit', (event) => {
            if (!window.confirm('Review and confirm this purchase before saving.')) {
                event.preventDefault();
            }
        });
        return;
    }

    const valueFor = (name) => {
        const field = form.elements.namedItem(name);
        return field && typeof field.value === 'string' ? field.value.trim() : '';
    };

    const confirmButton = dialog.querySelector('[data-confirm-submit]');
    const cancelButton = dialog.querySelector('[data-confirm-cancel]');
    const description = dialog.querySelector('[data-confirm-description]');

    form.addEventListener('submit', (event) => {
        if (form.dataset.purchaseConfirmed === 'true') {
            delete form.dataset.purchaseConfirmed;
            return;
        }

        event.preventDefault();
        const buyerName = form.dataset.purchaseBuyer
            || [valueFor('first_name'), valueFor('middle_name'), valueFor('last_name')].filter(Boolean).join(' ')
            || 'New buyer';
        const values = {
            buyer: buyerName,
            device_type: valueFor('device_type') || 'Not selected',
            model: valueFor('model') || 'Not provided',
            serial_number: valueFor('serial_number') || 'Not provided',
            purchase_date: valueFor('purchase_date') || 'Not provided',
        };

        dialog.querySelectorAll('[data-confirm-value]').forEach((element) => {
            element.textContent = values[element.dataset.confirmValue];
        });
        if (description) {
            description.textContent = valueFor('action') === 'create_buyer'
                ? 'This will create the buyer account and save the first purchase together.'
                : 'Review the device information before adding it to this buyer’s purchase history.';
        }

        dialog.showModal();
    });

    cancelButton?.addEventListener('click', () => dialog.close());
    confirmButton?.addEventListener('click', () => {
        form.dataset.purchaseConfirmed = 'true';
        dialog.close();
        form.requestSubmit();
    });
    dialog.addEventListener('click', (event) => {
        if (event.target === dialog) {
            dialog.close();
        }
    });
});
