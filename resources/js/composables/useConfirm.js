import { reactive } from 'vue';

const state = reactive({
    visible: false,
    title: 'Confirmar',
    message: '',
    confirmText: 'Confirmar',
    cancelText: 'Cancelar',
    resolve: null,
});

function confirm({ title, message, confirmText = 'Confirmar', cancelText = 'Cancelar' }) {
    state.title = title ?? 'Confirmar';
    state.message = message ?? '';
    state.confirmText = confirmText;
    state.cancelText = cancelText;
    state.visible = true;
    return new Promise((resolve) => {
        state.resolve = resolve;
    });
}

function handleConfirm() {
    state.visible = false;
    state.resolve?.(true);
    state.resolve = null;
}

function handleCancel() {
    state.visible = false;
    state.resolve?.(false);
    state.resolve = null;
}

export function useConfirm() {
    return { confirm, state, handleConfirm, handleCancel };
}