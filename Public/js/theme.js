function applyTheme(themePreference) {
    const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
    const resolvedTheme = (themePreference === 'auto')
        ? (prefersDark ? 'dark' : 'light')
        : themePreference;

    document.documentElement.setAttribute('data-theme', resolvedTheme);
}

function setTheme(themePreference) {
    localStorage.setItem('mailsys_theme', themePreference);
    applyTheme(themePreference);

    // Sincronizar ambos selectores si existen en pantalla
    const configSelect = document.getElementById('themeSelector');
    const navSelect = document.getElementById('themeSelectorNav');
    if (configSelect) configSelect.value = themePreference;
    if (navSelect) navSelect.value = themePreference;
}

// Al cargar el DOM, marcar la opción guardada en el selector
document.addEventListener('DOMContentLoaded', function () {
    const savedTheme = localStorage.getItem('mailsys_theme') || 'auto';
    setTheme(savedTheme);

    // Escuchar si el usuario cambia el tema de Windows en tiempo real mientras usa "auto"
    window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', function () {
        if ((localStorage.getItem('mailsys_theme') || 'auto') === 'auto') {
            applyTheme('auto');
        }
    });
});

const THEME_ORDER = ['auto', 'light', 'dark'];
const THEME_LABELS = {
    auto: 'Tema: Automático (Sistema)',
    light: 'Tema: Modo Claro',
    dark: 'Tema: Modo Oscuro'
};

function applyTheme(themePreference) {
    const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
    const resolvedTheme = (themePreference === 'auto')
        ? (prefersDark ? 'dark' : 'light')
        : themePreference;

    document.documentElement.setAttribute('data-theme', resolvedTheme);
}

function setTheme(themePreference) {
    localStorage.setItem('mailsys_theme', themePreference);
    applyTheme(themePreference);

    const btn = document.getElementById('themeToggleBtn');
    if (btn) {
        btn.title = THEME_LABELS[themePreference] || 'Cambiar tema';
    }

    const configSelect = document.getElementById('themeSelector');
    if (configSelect) configSelect.value = themePreference;
}

function cycleTheme() {
    const current = localStorage.getItem('mailsys_theme') || 'auto';
    const nextIndex = (THEME_ORDER.indexOf(current) + 1) % THEME_ORDER.length;
    setTheme(THEME_ORDER[nextIndex]);
}

document.addEventListener('DOMContentLoaded', function () {
    const savedTheme = localStorage.getItem('mailsys_theme') || 'auto';
    setTheme(savedTheme);

    window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', function () {
        if ((localStorage.getItem('mailsys_theme') || 'auto') === 'auto') {
            applyTheme('auto');
        }
    });
});