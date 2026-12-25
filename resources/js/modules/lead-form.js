/**
 * Enquiry form.
 * - Full form (data-steps="off" in the HTML): shows one step at a time. Without this script
 *   both steps show as one ordinary form.
 * - Every form: shows "Sending…" and blocks a second submit.
 * - After a failed submit, opens the step with the first error and focuses the summary.
 */
export function initLeadForms(root = document) {
    root.querySelectorAll('[data-lead-form]').forEach((form) => {
        guardSubmit(form);
        if (form.dataset.steps === 'off') initSteps(form);
        form.querySelector('[data-error-summary]')?.focus();
    });
}

function guardSubmit(form) {
    const button = form.querySelector('[data-submit]');
    const status = form.querySelector('[data-form-status]');
    const label = button?.textContent;

    form.addEventListener('submit', (event) => {
        if (form.dataset.sending === 'true') {
            event.preventDefault();
            return;
        }
        form.dataset.sending = 'true';
        if (button) {
            button.setAttribute('aria-disabled', 'true');
            button.textContent = 'Sending…';
        }
        if (status) status.textContent = 'Sending your enquiry…';
    });

    // Coming back with the browser's Back button restores the page as it was: reset it.
    window.addEventListener('pageshow', () => {
        delete form.dataset.sending;
        if (button) {
            button.removeAttribute('aria-disabled');
            button.textContent = label;
        }
        if (status) status.textContent = '';
    });
}

function initSteps(form) {
    const steps = [...form.querySelectorAll('[data-step]')];
    if (steps.length < 2) return;

    const stepActions = form.querySelector('[data-step-actions]');
    const next = form.querySelector('[data-step-next]');
    const back = form.querySelector('[data-step-back]');
    const submit = form.querySelector('[data-submit]');

    const show = (index, focus) => {
        steps.forEach((step, i) => step.toggleAttribute('data-current', i === index));
        const last = index === steps.length - 1;
        if (back) back.hidden = !last;
        if (submit) submit.hidden = !last;
        if (focus) steps[index].querySelector('input, select, textarea')?.focus();
    };

    form.dataset.steps = 'on';
    if (stepActions) stepActions.hidden = false;

    next?.addEventListener('click', () => {
        const fields = [...steps[0].querySelectorAll('input, select, textarea')];
        if (fields.every((field) => field.reportValidity())) show(1, true);
    });
    back?.addEventListener('click', () => show(0, true));

    // Start on the step holding the first error, if the server sent the form back.
    const firstInvalid = form.querySelector('[aria-invalid="true"]');
    const startAt = firstInvalid ? Math.max(0, steps.findIndex((step) => step.contains(firstInvalid))) : 0;
    show(startAt, false);
}
