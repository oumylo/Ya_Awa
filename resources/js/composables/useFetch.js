import { onScopeDispose, ref, toValue, watch } from 'vue';
import { api } from '@/lib/api.js';

/**
 * DEMANDE 22 : charger des données depuis l'API.
 * - url peut être un texte, une ref ou une fonction : si elle change, on recharge ;
 * - une ancienne requête est annulée quand une nouvelle part (pas de données dupliquées) ;
 * - la requête en cours est annulée quand le composant disparaît (nettoyage).
 */
export function useFetch(url, { immediate = true } = {}) {
    const data = ref(null);
    const error = ref(null);
    const loading = ref(false);

    let controller = null;

    async function execute() {
        const target = toValue(url);
        if (!target) {
            return;
        }

        controller?.abort();
        const current = new AbortController();
        controller = current;

        loading.value = true;
        error.value = null;

        try {
            const result = await api(target, { signal: current.signal });
            if (controller === current) {
                data.value = result;
            }
        } catch (err) {
            if (err.name !== 'AbortError' && controller === current) {
                error.value = err;
                data.value = null;
            }
        } finally {
            if (controller === current) {
                loading.value = false;
            }
        }
    }

    watch(() => toValue(url), execute, { immediate });

    onScopeDispose(() => controller?.abort());

    return { data, error, loading, execute, retry: execute };
}
