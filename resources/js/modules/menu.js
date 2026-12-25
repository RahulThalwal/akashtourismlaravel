/**
 * Header menu.
 * - Phones: folds the menu behind the toggle button. Without this script it stays open.
 * - Dropdowns are <details>: this closes the others when one opens, and closes them on
 *   Escape or a click outside.
 */
export function initMenu(root = document) {
    const header = root.querySelector('[data-site-header]');
    if (!header) return;

    const toggle = header.querySelector('[data-menu-toggle]');
    const dropdowns = [...header.querySelectorAll('[data-dropdown]')];

    if (toggle) {
        const iconOpen = toggle.querySelector('[data-icon-open]');
        const iconClose = toggle.querySelector('[data-icon-close]');

        const setOpen = (open) => {
            header.dataset.menu = open ? 'open' : 'closed';
            toggle.setAttribute('aria-expanded', String(open));
            iconOpen?.toggleAttribute('hidden', open);
            iconClose?.toggleAttribute('hidden', !open);
        };

        setOpen(false);
        toggle.hidden = false;
        toggle.addEventListener('click', () => setOpen(header.dataset.menu !== 'open'));

        header.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && header.dataset.menu === 'open' && !dropdowns.some((d) => d.open)) {
                setOpen(false);
                toggle.focus();
            }
        });
    }

    const closeAll = (except) => dropdowns.forEach((d) => { if (d !== except) d.open = false; });

    dropdowns.forEach((dropdown) => {
        dropdown.addEventListener('toggle', () => { if (dropdown.open) closeAll(dropdown); });
        dropdown.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && dropdown.open) {
                event.stopPropagation();
                dropdown.open = false;
                dropdown.querySelector('summary')?.focus();
            }
        });
    });

    document.addEventListener('click', (event) => {
        if (!dropdowns.some((d) => d.contains(event.target))) closeAll();
    });
}
