const menuButton = document.querySelector('[data-menu-toggle]');
const navigation = document.querySelector('[data-navigation]');
const header = document.querySelector('[data-header]');
const mobileViewport = window.matchMedia('(max-width: 900px)');

if (header && document.querySelector('#main > .hero:first-child')) {
    const updateHeader = () => header.toggleAttribute('data-at-top', window.scrollY <= 0);
    updateHeader();
    window.addEventListener('scroll', updateHeader, { passive: true });
    window.addEventListener('pageshow', updateHeader);
}

if (menuButton && navigation && header) {
    const setMenu = (open, returnFocus = false) => {
        navigation.classList.toggle('is-open', open);
        navigation.hidden = mobileViewport.matches && !open;
        menuButton.setAttribute('aria-expanded', String(open));
        menuButton.setAttribute('aria-label', open ? 'Close navigation' : 'Open navigation');
        if (returnFocus) menuButton.focus();
    };
    setMenu(false);
    menuButton.addEventListener('click', () => setMenu(menuButton.getAttribute('aria-expanded') !== 'true'));
    mobileViewport.addEventListener('change', () => setMenu(false));
    navigation.addEventListener('click', (event) => {
        if (event.target.closest('a') && mobileViewport.matches) setMenu(false, true);
    });
    document.addEventListener('click', (event) => {
        if (!header.contains(event.target) && mobileViewport.matches) setMenu(false);
    });
    document.addEventListener('keydown', (event) => {
        if (!mobileViewport.matches || menuButton.getAttribute('aria-expanded') !== 'true') return;
        if (event.key === 'Escape') setMenu(false, true);
        if (event.key === 'Tab') {
            const items = [menuButton, ...navigation.querySelectorAll('a, button')];
            const first = items[0];
            const last = items[items.length - 1];
            if (event.shiftKey && document.activeElement === first) { event.preventDefault(); last.focus(); }
            if (!event.shiftKey && document.activeElement === last) { event.preventDefault(); first.focus(); }
        }
    });
    header.setAttribute('data-navigation-ready', '');
}
document.querySelectorAll('[data-password-toggle]').forEach((button) => {
    button.addEventListener('click', () => {
        const input = document.getElementById(button.dataset.passwordToggle);
        const visible = input.type === 'password';
        input.type = visible ? 'text' : 'password';
        input.toggleAttribute('data-password-visible', visible);
        button.textContent = visible ? 'Hide' : 'Show';
        button.setAttribute('aria-pressed', String(visible));
        button.setAttribute('aria-label', `${visible ? 'Hide' : 'Show'} ${button.dataset.label}`);
    });
});
document.querySelectorAll('[data-submit-form]').forEach((form) => {
    const button = form.querySelector('[data-submit-button]');
    if (!button) return;
    button.dataset.readyText = button.textContent;
    form.addEventListener('submit', () => { button.disabled = true; button.textContent = button.dataset.loadingLabel || 'Please wait…'; });
});
window.addEventListener('pageshow', () => {
    document.querySelectorAll('[data-submit-button]').forEach((button) => {
        button.disabled = false;
        if (button.dataset.readyText) button.textContent = button.dataset.readyText;
    });
});
