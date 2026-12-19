import { computed, watchEffect } from 'vue';
import { usePreferencesStore } from '@/stores/preferences.js';

let applied = false;

/**
 * DEMANDE 19 : le thème vient du store préférences (source unique).
 * Le CSS du template utilise :root[data-theme="dark"].
 */
export function useTheme() {
    const preferences = usePreferencesStore();

    if (!applied && typeof document !== 'undefined') {
        applied = true;
        watchEffect(() => {
            document.documentElement.dataset.theme = preferences.theme;
        });
    }

    const isDark = computed(() => preferences.theme === 'dark');

    function setTheme(value) {
        preferences.theme = value === 'dark' ? 'dark' : 'light';
    }

    function toggleTheme() {
        setTheme(isDark.value ? 'light' : 'dark');
    }

    return { theme: computed(() => preferences.theme), isDark, setTheme, toggleTheme };
}
