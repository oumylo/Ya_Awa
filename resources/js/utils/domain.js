export function normalize(text) {
    if (!text) return '';

    return text
        .toString()
        .normalize('NFD')
        .replace(/[\u0300-\u036f]/g, '')
        .toLowerCase();
}

export function effectivePrice(product) {
    if (
        product.sale_price != null &&
        product.sale_price > 0 &&
        product.sale_price < product.price
    ) {
        return product.sale_price;
    }

    return product.price;
}

// Affiche un montant comme dans le template : 17 500 FCFA
export function money(price) {
    return `${Math.round(Number(price) || 0).toLocaleString('fr-FR')} FCFA`;
}

export function stockState(stock) {
    return stock === 0
        ? 'empty'
        : stock <= 5
            ? 'low'
            : 'available';
}

export function filterProducts(products, filters) {
    if (!products) return [];

    const filtered = products.filter((product) => {
        const search = normalize(filters.search);
        const productName = normalize(product.name || '');

        if (!productName.includes(search)) {
            return false;
        }

        if (
            filters.categoryId !== '' &&
            String(product.category_id) !== String(filters.categoryId)
        ) {
            return false;
        }

        if (
            filters.availability === 'available' &&
            product.stock <= 0
        ) {
            return false;
        }

        if (
            filters.availability === 'promo' &&
            effectivePrice(product) >= product.price
        ) {
            return false;
        }

        return true;
    });

    return filtered.sort((a, b) => {
        if (filters.sort === 'price-asc') {
            return effectivePrice(a) - effectivePrice(b);
        }

        if (filters.sort === 'price-desc') {
            return effectivePrice(b) - effectivePrice(a);
        }

        return normalize(a.name || '').localeCompare(
            normalize(b.name || '')
        );
    });
}
