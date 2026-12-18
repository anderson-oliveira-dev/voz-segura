import { ref, onMounted } from 'vue';

const STORAGE_KEY = 'voz-segura-theme';
const theme = ref('light');

function applyTheme(value) {
    theme.value = value;
    document.documentElement.setAttribute('data-bs-theme', value);
    localStorage.setItem(STORAGE_KEY, value);
}

function initTheme() {
    const saved = localStorage.getItem(STORAGE_KEY);
    if (saved === 'light' || saved === 'dark') {
        applyTheme(saved);
        return;
    }
    const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
    applyTheme(prefersDark ? 'dark' : 'light');
}

function toggleTheme() {
    applyTheme(theme.value === 'dark' ? 'light' : 'dark');
}

export function useTheme() {
    onMounted(() => {
        if (!document.documentElement.hasAttribute('data-bs-theme')) {
            initTheme();
        }
    });
    return { theme, toggleTheme, initTheme, applyTheme };
}