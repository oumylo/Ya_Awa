<script setup>
import { useForm } from 'vee-validate';
import { computed, nextTick, ref, watch } from 'vue';
import { useProductsStore } from '@/stores/products.js';

/**
 * DEMANDES 12 / 13 / 18 : un seul formulaire pour ajouter et modifier.
 * - en modification, on COPIE le produit reçu en prop (on ne modifie jamais la prop) ;
 * - useForm de VeeValidate valide les champs ;
 * - après POST ou PATCH, le store met la liste à jour et on émet saved.
 */
const props = defineProps({
    product: {
        type: Object,
        default: null,
    },
    categories: {
        type: Array,
        required: true,
    },
});

const emit = defineEmits({
    saved: (product) => Boolean(product?.id),
    cancel: null,
});

const store = useProductsStore();
const isEdit = computed(() => Boolean(props.product));

function copyOf(product) {
    return {
        name: product?.name ?? '',
        category_id: product?.category_id ? String(product.category_id) : '',
        unit: product?.unit ?? '',
        price: product?.price ?? '',
        sale_price: product?.sale_price ?? '',
        stock: product?.stock ?? 0,
        origin: product?.origin ?? '',
        description: product?.description ?? '',
        image: product?.image ?? '',
        active: product ? Boolean(product.active) : true,
        featured: product ? Boolean(product.featured) : false,
    };
}

function isWholeNumber(value) {
    return value !== '' && value !== null && Number.isInteger(Number(value));
}

const { defineField, errors, handleSubmit, resetForm, setErrors, isSubmitting, values } = useForm({
    initialValues: copyOf(props.product),
    validationSchema: {
        name: (value) => (value && value.trim().length >= 2) || 'Le nom du produit est obligatoire.',
        category_id: (value) => Boolean(value) || 'Choisissez une catégorie.',
        unit: (value) => Boolean(value && value.trim()) || 'L’unité de vente est obligatoire.',
        price: (value) => (isWholeNumber(value) && Number(value) > 0) || 'Le prix doit être un nombre entier positif.',
        sale_price: (value, { form }) => {
            if (value === '' || value === null) return true;
            if (!isWholeNumber(value) || Number(value) <= 0) return 'Le prix promotionnel doit être positif.';
            return Number(value) < Number(form.price) || 'Le prix promotionnel doit être inférieur au prix normal.';
        },
        stock: (value) => (isWholeNumber(value) && Number(value) >= 0) || 'Le stock doit être un nombre entier.',
    },
});

const [name, nameAttrs] = defineField('name');
const [categoryId] = defineField('category_id');
const [unit] = defineField('unit');
const [price] = defineField('price');
const [salePrice] = defineField('sale_price');
const [stock] = defineField('stock');
const [origin] = defineField('origin');
const [description] = defineField('description');
const [image] = defineField('image');
const [active] = defineField('active');
const [featured] = defineField('featured');

// DEMANDE 13 : si le produit reçu change, on recopie ses valeurs dans le formulaire
watch(
    () => props.product,
    (product) => resetForm({ values: copyOf(product) }),
);

// Aperçu de l'image
const preview = computed(() => values.image || '/images/placeholder.svg');
const previewFailed = ref(false);
watch(() => values.image, () => {
    previewFailed.value = false;
});

// DEMANDE 18 : référence de template vers le premier champ invalide
const form = ref(null);
const order = ['name', 'category_id', 'unit', 'price', 'sale_price', 'stock'];

async function focusFirstError() {
    await nextTick();
    const first = order.find((field) => errors.value[field]);
    form.value?.querySelector(`[name="${first}"]`)?.focus();
}

const serverError = ref('');

const submit = handleSubmit(async (formValues) => {
    serverError.value = '';

    const payload = {
        ...formValues,
        name: formValues.name.trim(),
        category_id: Number(formValues.category_id),
        price: Number(formValues.price),
        sale_price: formValues.sale_price === '' || formValues.sale_price === null ? null : Number(formValues.sale_price),
        stock: Number(formValues.stock),
    };

    try {
        const saved = isEdit.value
            ? await store.update(props.product.id, payload)
            : await store.create(payload);
        emit('saved', saved);
    } catch (error) {
        if (error.status === 422 && error.data?.errors) {
            setErrors(Object.fromEntries(
                Object.entries(error.data.errors).map(([field, messages]) => [field, messages[0]]),
            ));
            focusFirstError();
        } else {
            serverError.value = error.message;
        }
    }
}, focusFirstError);
</script>

<template>
    <div class="form-side-grid">
        <form ref="form" class="panel product-form" data-component="ProductForm" novalidate @submit.prevent="submit">
            <div class="section-heading">
                <h2>{{ isEdit ? 'Modifier le produit' : 'Nouveau produit' }}</h2>
                <button class="text-button" type="button" @click="emit('cancel')">Annuler</button>
            </div>
            <p v-if="serverError" class="notice danger" role="alert">{{ serverError }}</p>
            <div class="form-grid">
                <label class="field span-2" for="field-name">
                    Nom du produit *
                    <input
                        id="field-name"
                        v-model="name"
                        v-bind="nameAttrs"
                        v-focus
                        :aria-invalid="Boolean(errors.name)"
                        name="name"
                        placeholder="Exemple : Bissap séché"
                        type="text"
                    />
                    <span class="field-error">{{ errors.name }}</span>
                </label>
                <label class="field" for="field-categoryId">
                    Catégorie *
                    <select id="field-categoryId" v-model="categoryId" :aria-invalid="Boolean(errors.category_id)" name="category_id">
                        <option value="">Choisir une catégorie</option>
                        <option v-for="category in categories" :key="category.id" :value="String(category.id)">
                            {{ category.name }}
                        </option>
                    </select>
                    <span class="field-error">{{ errors.category_id }}</span>
                </label>
                <label class="field" for="field-unit">
                    Unité de vente *
                    <input id="field-unit" v-model="unit" :aria-invalid="Boolean(errors.unit)" name="unit" placeholder="kg, sac de 25 kg…" type="text" />
                    <span class="field-error">{{ errors.unit }}</span>
                </label>
                <label class="field" for="field-price">
                    Prix normal (FCFA) *
                    <input id="field-price" v-model="price" :aria-invalid="Boolean(errors.price)" min="1" name="price" step="1" type="number" />
                    <span class="field-error">{{ errors.price }}</span>
                </label>
                <label class="field" for="field-salePrice">
                    Prix promotionnel (facultatif)
                    <input id="field-salePrice" v-model="salePrice" :aria-invalid="Boolean(errors.sale_price)" min="1" name="sale_price" step="1" type="number" />
                    <span class="field-error">{{ errors.sale_price }}</span>
                </label>
                <label class="field" for="field-stock">
                    Stock disponible *
                    <input id="field-stock" v-model="stock" :aria-invalid="Boolean(errors.stock)" min="0" name="stock" step="1" type="number" />
                    <span class="field-error">{{ errors.stock }}</span>
                </label>
                <label class="field" for="field-origin">
                    Origine
                    <input id="field-origin" v-model="origin" name="origin" placeholder="Exemple : Kaolack" type="text" />
                </label>
                <label class="field span-2" for="field-description">
                    Description
                    <textarea id="field-description" v-model="description" name="description" placeholder="Présentez le produit en quelques mots…" rows="4"></textarea>
                </label>
                <label class="field span-2" for="field-image">
                    Adresse de l’image
                    <input id="field-image" v-model="image" name="image" placeholder="/images/mon-produit.svg" type="text" />
                </label>
                <div class="span-2">
                    <label class="checkbox">
                        <input v-model="active" name="active" type="checkbox" />
                        Produit actif dans la boutique
                    </label>
                    <label class="checkbox">
                        <input v-model="featured" name="featured" type="checkbox" />
                        Afficher dans les produits du moment
                    </label>
                </div>
            </div>
            <button class="btn" data-action="enregistrer-produit" type="submit" :disabled="isSubmitting">
                {{ isSubmitting ? 'Enregistrement…' : isEdit ? 'Enregistrer les modifications' : 'Ajouter le produit' }}
            </button>
        </form>
        <aside class="panel image-preview-panel">
            <p class="overline">L’APERÇU</p>
            <img
                alt="Aperçu de l’image du produit"
                height="240"
                :src="previewFailed ? '/images/placeholder.svg' : preview"
                width="300"
                @error="previewFailed = true"
            />
            <h3>{{ name || 'Votre prochain produit' }}</h3>
            <p v-if="previewFailed" class="field-error">Cette image est introuvable.</p>
            <p v-else class="muted small">Une image claire donne envie de découvrir le produit.</p>
            <hr />
            <p class="small"><strong>À vérifier avant de sauvegarder</strong></p>
            <p class="muted small">
                Prix positif, stock entier, catégorie existante. Un prix promotionnel est toujours inférieur au prix normal.
            </p>
        </aside>
    </div>
</template>
