(() => {
    const storageKey = 'bcaHubTheme';
    const root = document.documentElement;

    const getPreferredTheme = () => {
        const saved = localStorage.getItem(storageKey);
        if (saved === 'dark' || saved === 'light') return saved;
        return window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
    };

    const applyTheme = (theme) => {
        root.setAttribute('data-theme', theme);
        const button = document.getElementById('themeToggle');
        if (button) {
            button.textContent = theme === 'dark' ? '☀️' : '🌙';
            button.title = theme === 'dark' ? 'Use light mode' : 'Use dark mode';
            button.setAttribute('aria-label', button.title);
        }
    };

    applyTheme(getPreferredTheme());

    document.addEventListener('DOMContentLoaded', () => {
        if (!document.getElementById('themeToggle')) {
            const button = document.createElement('button');
            button.id = 'themeToggle';
            button.className = 'theme-floating-button';
            button.type = 'button';
            document.body.appendChild(button);
        }

        applyTheme(getPreferredTheme());
        document.getElementById('themeToggle').addEventListener('click', () => {
            const next = root.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
            localStorage.setItem(storageKey, next);
            applyTheme(next);
        });
    });
})();
