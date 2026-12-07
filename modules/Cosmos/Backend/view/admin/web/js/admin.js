/* Cosmos admin behaviour. No dependencies; every feature is opt-in via data-* attributes. */
(() => {
    'use strict';

    const $ = (selector, root = document) => root.querySelector(selector);
    const $$ = (selector, root = document) => Array.from(root.querySelectorAll(selector));

    /* Sidebar flyouts: [data-flyout="id"] toggles #id; Esc, backdrop or [data-flyout-close] closes. */
    let backdrop = null;
    const closeFlyouts = () => {
        $$('[data-flyout]').forEach((button) => {
            button.setAttribute('aria-expanded', 'false');
            const panel = document.getElementById(button.dataset.flyout);
            if (panel) panel.hidden = true;
        });
        backdrop?.remove();
        backdrop = null;
    };
    $$('[data-flyout]').forEach((button) => {
        button.addEventListener('click', () => {
            const open = button.getAttribute('aria-expanded') === 'true';
            closeFlyouts();
            if (open) return;
            button.setAttribute('aria-expanded', 'true');
            document.getElementById(button.dataset.flyout).hidden = false;
            backdrop = Object.assign(document.createElement('div'), { className: 'nav-backdrop' });
            backdrop.addEventListener('click', closeFlyouts);
            document.body.append(backdrop);
        });
    });
    $$('[data-flyout-close]').forEach((el) => el.addEventListener('click', closeFlyouts));

    /* Dropdowns: [data-dropdown] > [data-dropdown-toggle] + [data-dropdown-panel]. */
    const closeDropdowns = (except) => $$('[data-dropdown]').forEach((dropdown) => {
        if (dropdown === except) return;
        $('[data-dropdown-panel]', dropdown).hidden = true;
        $('[data-dropdown-toggle]', dropdown).setAttribute('aria-expanded', 'false');
    });
    $$('[data-dropdown]').forEach((dropdown) => {
        const toggle = $('[data-dropdown-toggle]', dropdown);
        const panel = $('[data-dropdown-panel]', dropdown);
        toggle.addEventListener('click', (event) => {
            event.stopPropagation();
            closeDropdowns(dropdown);
            panel.hidden = !panel.hidden;
            toggle.setAttribute('aria-expanded', String(!panel.hidden));
        });
    });
    document.addEventListener('click', (event) => {
        if (!event.target.closest('[data-dropdown]')) closeDropdowns();
    });
    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') { closeFlyouts(); closeDropdowns(); }
    });

    /* Dismissable messages. */
    document.addEventListener('click', (event) => {
        const button = event.target.closest('[data-dismiss]');
        if (button) button.parentElement.remove();
    });

    /* Confirmation: any link/button/form submitter with data-confirm="Text". */
    const dialog = $('#confirm-dialog');
    let confirmed = null;
    document.addEventListener('click', (event) => {
        const trigger = event.target.closest('[data-confirm]');
        if (!trigger || !dialog || trigger === confirmed) { confirmed = null; return; }
        event.preventDefault();
        $('[data-confirm-text]', dialog).textContent = trigger.dataset.confirm;
        dialog.showModal();
        dialog.addEventListener('close', () => {
            if (dialog.returnValue !== 'ok') return;
            confirmed = trigger;
            trigger.click();
        }, { once: true });
    });

    /* Sticky title bar gets a solid background once the page scrolls. */
    const bar = $('#page-title-bar');
    if (bar) {
        const sentinel = document.createElement('div');
        bar.before(sentinel);
        new IntersectionObserver(([entry]) => bar.classList.toggle('is-stuck', !entry.isIntersecting)).observe(sentinel);
    }

    /* Collapsible sections remember their state: [data-collapsible="key"] with a [data-collapsible-toggle]. */
    $$('[data-collapsible]').forEach((section) => {
        const key = 'cosmos.collapse.' + section.dataset.collapsible;
        const toggle = $('[data-collapsible-toggle]', section);
        const stored = localStorage.getItem(key);
        if (stored !== null) section.classList.toggle('is-collapsed', stored === '1');
        toggle?.setAttribute('aria-expanded', String(!section.classList.contains('is-collapsed')));
        toggle?.addEventListener('click', () => {
            const collapsed = section.classList.toggle('is-collapsed');
            toggle.setAttribute('aria-expanded', String(!collapsed));
            localStorage.setItem(key, collapsed ? '1' : '0');
        });
    });

    /* "Use default" checkboxes: [data-inherit="field-id"] disables the field while checked. */
    $$('[data-inherit]').forEach((checkbox) => {
        const sync = () => $$(`[data-inherit-target="${checkbox.dataset.inherit}"]`).forEach((input) => { input.disabled = checkbox.checked; });
        checkbox.addEventListener('change', sync);
        sync();
    });

    /* Dependent fields: [data-depends='{"field-id": ["1"]}'] is shown only when every listed field has one of the values. */
    const dependents = $$('[data-depends]');
    const valueOf = (id) => {
        const input = document.getElementById(id);
        if (!input) return null;
        if (input.type === 'checkbox') return input.checked ? '1' : '0';
        return input.value;
    };
    const evaluate = () => dependents.forEach((row) => {
        const rules = JSON.parse(row.dataset.depends);
        row.hidden = !Object.entries(rules).every(([id, values]) => [].concat(values).map(String).includes(valueOf(id)));
    });
    if (dependents.length) { document.addEventListener('change', evaluate); evaluate(); }
})();
