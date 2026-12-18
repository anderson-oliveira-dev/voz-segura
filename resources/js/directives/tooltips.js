import { Tooltip } from 'bootstrap';

export const vTooltip = {
    mounted(el, binding) {
        const options = typeof binding.value === 'string'
            ? { title: binding.value }
            : { ...binding.value };

        el._tooltip = new Tooltip(el, options);
    },
    updated(el, binding) {
        const newTitle = typeof binding.value === 'string'
            ? binding.value
            : binding.value?.title;

        if (newTitle && el._tooltip) {
            el._tooltip.setContent({ '.tooltip-inner': newTitle });
        }
    },
    unmounted(el) {
        el._tooltip?.dispose();
        delete el._tooltip;
    },
};