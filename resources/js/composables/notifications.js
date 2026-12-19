import { inject, reactive } from 'vue';

// DEMANDE 17 : un service de notifications fourni avec provide et lu avec inject
export const NOTIFY_KEY = Symbol('notifications');

let nextId = 1;

export function createNotifications() {
    const state = reactive({ items: [] });
    const timers = new Map();

    function dismiss(id) {
        clearTimeout(timers.get(id));
        timers.delete(id);
        state.items = state.items.filter((item) => item.id !== id);
    }

    // type : 'info', 'success' ou 'error' ; duration en millisecondes (0 = reste affichée)
    function notify(message, type = 'info', duration = 4000) {
        const id = nextId++;
        state.items.push({ id, message, type });

        if (duration > 0) {
            timers.set(id, setTimeout(() => dismiss(id), duration));
        }

        // Au maximum 4 notifications visibles
        if (state.items.length > 4) {
            dismiss(state.items[0].id);
        }

        return id;
    }

    return {
        state,
        notify,
        dismiss,
        success: (message) => notify(message, 'success'),
        error: (message) => notify(message, 'error', 6000),
    };
}

export function useNotifications() {
    const service = inject(NOTIFY_KEY, null);

    if (!service) {
        throw new Error('Le service de notifications n’est pas fourni.');
    }

    return service;
}
