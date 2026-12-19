import { nextTick } from 'vue';

/**
 * DEMANDE 18 : v-focus place le curseur dans le champ dès qu'il apparaît.
 * v-focus="false" désactive le focus ; v-focus="open" le donne quand open devient vrai.
 */
export const vFocus = {
    mounted(el, binding) {
        if (binding.value !== false) {
            nextTick(() => el.focus());
        }
    },
    updated(el, binding) {
        if (binding.value && !binding.oldValue) {
            nextTick(() => el.focus());
        }
    },
};
