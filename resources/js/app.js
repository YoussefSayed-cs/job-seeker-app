const themeButton = document.querySelector('[data-theme-toggle]');
const root = document.documentElement;

function updateThemeButton(theme) {
    if (!themeButton) return;

    const nextTheme = theme === 'dark' ? 'light' : 'dark';
    themeButton.setAttribute('aria-label', `Switch to ${nextTheme} mode`);
    themeButton.setAttribute('title', `Switch to ${nextTheme} mode`);

    const label = themeButton.querySelector('.theme-label');
    if (label) label.textContent = nextTheme === 'dark' ? 'Dark' : 'Light';
}

updateThemeButton(root.dataset.theme || 'light');

themeButton?.addEventListener('click', () => {
    const theme = root.dataset.theme === 'dark' ? 'light' : 'dark';
    root.dataset.theme = theme;
    window.localStorage.setItem('shagalni-theme', theme);
    updateThemeButton(theme);
});

const menuButton = document.querySelector('[data-menu-toggle]');
const mobileNavigation = document.querySelector('[data-mobile-nav]');

menuButton?.addEventListener('click', () => {
    const isOpen = menuButton.getAttribute('aria-expanded') === 'true';
    menuButton.setAttribute('aria-expanded', String(!isOpen));
    menuButton.setAttribute('aria-label', isOpen ? 'Open navigation' : 'Close navigation');
    mobileNavigation?.classList.toggle('is-open', !isOpen);
});

mobileNavigation?.querySelectorAll('a').forEach((link) => {
    link.addEventListener('click', () => {
        mobileNavigation.classList.remove('is-open');
        menuButton?.setAttribute('aria-expanded', 'false');
        menuButton?.setAttribute('aria-label', 'Open navigation');
    });
});
