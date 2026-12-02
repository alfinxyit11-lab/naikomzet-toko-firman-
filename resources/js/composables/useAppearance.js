import { ref } from 'vue';

const THEME_KEY = 'naikomzet_theme';
const TEXT_SIZE_KEY = 'naikomzet_text_size';

const theme = ref(localStorage.getItem(THEME_KEY) || 'light');
const textSize = ref(localStorage.getItem(TEXT_SIZE_KEY) || 'md');

export function applyAppearance() {
    const html = document.documentElement;
    if (theme.value === 'dark') {
        html.classList.add('dark');
    } else {
        html.classList.remove('dark');
    }

    html.style.fontSize =
        textSize.value === 'sm' ? '14px' : textSize.value === 'lg' ? '18px' : '16px';
}

export function useAppearance() {
    const setTheme = (val) => {
        theme.value = val;
        localStorage.setItem(THEME_KEY, val);
        applyAppearance();
    };

    const toggleTheme = () => {
        setTheme(theme.value === 'dark' ? 'light' : 'dark');
    };

    const setTextSize = (val) => {
        textSize.value = val;
        localStorage.setItem(TEXT_SIZE_KEY, val);
        applyAppearance();
    };

    return {
        theme,
        textSize,
        setTheme,
        toggleTheme,
        setTextSize,
    };
}
