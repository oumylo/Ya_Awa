// DEMANDES 10 / 15 / 16 : libellés, étapes et transitions des commandes
export const STATUS_LABELS = {
    EN_ATTENTE: 'En attente',
    CONFIRMEE: 'Confirmée',
    EN_PREPARATION: 'En préparation',
    PRETE: 'Prête',
    TERMINEE: 'Terminée',
    ANNULEE: 'Annulée',
};

export const STEPS = ['EN_ATTENTE', 'CONFIRMEE', 'EN_PREPARATION', 'PRETE', 'TERMINEE'];

export const TRANSITIONS = {
    EN_ATTENTE: ['CONFIRMEE', 'ANNULEE'],
    CONFIRMEE: ['EN_PREPARATION', 'ANNULEE'],
    EN_PREPARATION: ['PRETE', 'ANNULEE'],
    PRETE: ['TERMINEE', 'ANNULEE'],
    TERMINEE: [],
    ANNULEE: [],
};

// Le texte du bouton qui mène à chaque statut
export const ACTION_LABELS = {
    CONFIRMEE: 'Confirmer',
    EN_PREPARATION: 'Préparer',
    PRETE: 'Déclarer prête',
    TERMINEE: 'Terminer',
    ANNULEE: 'Annuler',
};

export const STATUS_TONES = {
    EN_ATTENTE: 'warning',
    CONFIRMEE: 'info',
    EN_PREPARATION: 'info',
    PRETE: 'success',
    TERMINEE: 'success',
    ANNULEE: 'danger',
};

export function formatDate(iso, withTime = false) {
    if (!iso) {
        return '';
    }

    const date = new Date(iso);
    const day = date.toLocaleDateString('fr-FR');

    return withTime
        ? `${day} à ${date.toLocaleTimeString('fr-FR', { hour: '2-digit', minute: '2-digit' })}`
        : day;
}

export function fulfillmentLabel(order) {
    return order.fulfillment_mode === 'DELIVERY'
        ? `Livraison à ${order.zone}`
        : 'Retrait à Castors';
}
