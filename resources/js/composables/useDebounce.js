import { onScopeDispose, ref, watch } from 'vue';

/**
 * DEMANDE 22 : une copie de la valeur qui ne change qu'après une pause de saisie.
 * Utilisé pour la recherche du catalogue (on ne filtre pas à chaque touche).
 */
export function useDebounce(source, delay = 300) {
    const debounced = ref(source.value);
    let timer = null;

    watch(source, (value) => {
        clearTimeout(timer);
        timer = setTimeout(() => {
            debounced.value = value;
        }, delay);
    });

    onScopeDispose(() => clearTimeout(timer));

    return debounced;
}
