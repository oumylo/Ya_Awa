import { defineStore } from 'pinia';
import { computed, ref, watch } from 'vue';
import { api } from '@/lib/api.js';
import { effectivePrice } from '@/utils/domain.js';
import { bestDiscount } from '@/utils/pricing.js';

const STORAGE_KEY = 'teranga-cart';

function readSaved() {
    try {
        return JSON.parse(localStorage.getItem(STORAGE_KEY)) || {};
    } catch {
        return {};
    }
}

// DEMANDES 05 / 06 / 07 / 24 : le store du panier
export const useCartStore = defineStore('cart', () => {
    const saved = typeof window !== 'undefined' ? readSaved() : {};

    // Chaque ligne : { productId, name, unit, image, price, stock, active, quantity }
    const lines = ref(saved.lines || []);

    // DEMANDE 07 : le code promo appliqué { code, percent } ou null
    const promo = ref(saved.promo || null);

    // DEMANDE 06 : ouverture du tiroir panier
    const drawerOpen = ref(false);

    // On garde le panier si la page est rechargée
    watch([lines, promo], () => {
        localStorage.setItem(STORAGE_KEY, JSON.stringify({ lines: lines.value, promo: promo.value }));
    }, { deep: true });

    // Nombre de produits différents
    const lineCount = computed(() => lines.value.length);

    // Nombre total d'unités
    const unitCount = computed(() => {
        return lines.value.reduce((total, line) => total + line.quantity, 0);
    });

    // Sous-total arrondi au FCFA
    const subtotal = computed(() => {
        const total = lines.value.reduce((sum, line) => sum + line.price * line.quantity, 0);
        return Math.round(total);
    });

    // DEMANDE 07 : la meilleure remise entre fidélité et code promo
    const discount = computed(() => bestDiscount(subtotal.value, promo.value));

    const totalWithoutDelivery = computed(() => subtotal.value - discount.value.amount);

    // DEMANDE 24 : un panier est bloqué si un produit est inactif ou si le stock manque
    const problems = computed(() => {
        return lines.value
            .filter((line) => !line.active || line.stock === 0 || line.quantity > line.stock)
            .map((line) => ({
                productId: line.productId,
                message: !line.active || line.stock === 0
                    ? `${line.name} n’est plus disponible.`
                    : `Il ne reste que ${line.stock} ${line.unit} de ${line.name}.`,
            }));
    });

    const isValid = computed(() => lines.value.length > 0 && problems.value.length === 0);

    function findLine(productId) {
        return lines.value.find((line) => line.productId === productId);
    }

    // Ajouter un produit : s'il est déjà dans le panier, on fusionne les quantités
    function add(product, quantity = 1) {
        if (!product.active || product.stock === 0) {
            return false;
        }

        const line = findLine(product.id);

        if (line) {
            setQuantity(product.id, line.quantity + quantity);
            return true;
        }

        lines.value.push({
            productId: product.id,
            name: product.name,
            unit: product.unit,
            image: product.image,
            price: effectivePrice(product),
            stock: product.stock,
            active: product.active,
            quantity: Math.min(quantity, product.stock),
        });

        return true;
    }

    // Changer la quantité : jamais plus que le stock, et 0 retire la ligne
    function setQuantity(productId, quantity) {
        const line = findLine(productId);

        if (!line) {
            return;
        }

        const value = Math.floor(Number(quantity));

        if (!value || value < 1) {
            remove(productId);
            return;
        }

        line.quantity = Math.min(value, line.stock);
    }

    function increase(productId) {
        const line = findLine(productId);
        if (line) {
            setQuantity(productId, line.quantity + 1);
        }
    }

    function decrease(productId) {
        const line = findLine(productId);
        if (line) {
            setQuantity(productId, line.quantity - 1);
        }
    }

    function remove(productId) {
        lines.value = lines.value.filter((line) => line.productId !== productId);
    }

    function clear() {
        lines.value = [];
        promo.value = null;
    }

    // DEMANDE 07 : vérifier un code auprès de l'API
    async function applyCode(code) {
        const result = await api('/api/promo-codes/check', {
            method: 'POST',
            body: { code },
        });

        promo.value = { code: result.code, percent: result.percent };

        return result;
    }

    function removeCode() {
        promo.value = null;
    }

    /**
     * DEMANDE 24 : mettre les lignes à jour avec les produits frais du serveur.
     * Retourne la liste des prix qui ont changé, pour demander une nouvelle confirmation.
     */
    function syncWithProducts(products) {
        const changes = [];

        for (const product of products) {
            const line = findLine(product.id);
            if (!line) {
                continue;
            }

            const newPrice = effectivePrice(product);
            if (newPrice !== line.price) {
                changes.push({ name: line.name, oldPrice: line.price, newPrice });
                line.price = newPrice;
            }

            line.stock = product.stock;
            line.active = product.active;
            line.name = product.name;
            line.image = product.image;
        }

        // Un produit qui n'existe plus du tout est marqué indisponible
        const ids = products.map((product) => product.id);
        for (const line of lines.value) {
            if (!ids.includes(line.productId)) {
                line.active = false;
            }
        }

        return changes;
    }

    // DEMANDE 24 : recharger les produits du panier avant de commander
    async function recheck() {
        if (!lines.value.length) {
            return [];
        }

        const ids = lines.value.map((line) => line.productId).join(',');
        const products = await api(`/api/products?ids=${ids}`);

        return syncWithProducts(products);
    }

    function openDrawer() {
        drawerOpen.value = true;
    }

    function closeDrawer() {
        drawerOpen.value = false;
    }

    return {
        lines,
        promo,
        drawerOpen,
        lineCount,
        unitCount,
        subtotal,
        discount,
        totalWithoutDelivery,
        problems,
        isValid,
        add,
        setQuantity,
        increase,
        decrease,
        remove,
        clear,
        applyCode,
        removeCode,
        syncWithProducts,
        recheck,
        openDrawer,
        closeDrawer,
    };
});
