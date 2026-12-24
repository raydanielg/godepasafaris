for (const id of ['bookingForm', 'generalInquiryForm']) {
    const form = document.getElementById(id);
    if (!form) continue;

    const button = form.querySelector('button[type="submit"]');
    const widget = form.querySelector('.cf-turnstile');
    if (widget) widget.id = id + 'Turnstile';

    form.addEventListener('submit', async (event) => {
        event.preventDefault();
        if (button.disabled) return;

        const formData = new FormData(form);
        if (widget && !formData.get('cf-turnstile-response')) {
            showMessage('error', 'Complete the security check and try again.');
            return;
        }

        const label = button.innerHTML;
        button.disabled = true;
        button.textContent = 'Sending…';

        try {
            const response = await fetch(form.action, {
                method: 'POST',
                body: formData,
                headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
            });
            const data = await response.json().catch(() => ({}));
            // A completed or expired form gets a fresh token. Preserve
            // the typed values on errors; only reset after a real success.
            const updateFormToken = () => {
                const timing = form.querySelector('[name="form_ts"]');
                if (timing && typeof data.next_form_ts === 'string') {
                    timing.defaultValue = data.next_form_ts;
                    timing.value = data.next_form_ts;
                }
            };
            if (!response.ok || !data.success) {
                updateFormToken();
                const validationError = Object.values(data.errors || {}).flat()[0];
                showMessage('error', response.status === 419
                    ? 'Your session expired. Refresh the page and try again.'
                    : validationError || data.message || 'Unable to send your inquiry. Please try again.');
                return;
            }

            form.reset();
            updateFormToken();
            window.bootstrap?.Modal.getInstance(form.closest('.modal'))?.hide();
            showMessage('success', data.message);
        } catch {
            showMessage('error', 'Unable to send your inquiry. Please try again.');
        } finally {
            button.disabled = false;
            button.innerHTML = label;
            if (widget && window.turnstile) window.turnstile.reset('#' + widget.id);
        }
    });
}

function showMessage(icon, message) {
    if (window.Swal) {
        window.Swal.fire({ icon, text: message, confirmButtonColor: '#8B4513' });
    } else {
        window.alert(message);
    }
}
