import { reactive } from 'vue';

const state = reactive({
    toasts: [],
    nextId: 1,
});

function remove(id) {
    const index = state.toasts.findIndex((t) => t.id === id);
    if (index !== -1) state.toasts.splice(index, 1);
}

function add({ type = 'info', title = '', message = '', timeout = 4000 }) {
    const id = state.nextId++;
    state.toasts.push({ id, type, title, message });
    if (timeout > 0) {
        setTimeout(() => remove(id), timeout);
    }
    return id;
}

const toast = {
    success: (title, message) => add({ type: 'success', title, message }),
    error: (title, message) => add({ type: 'danger', title, message, timeout: 6000 }),
    warning: (title, message) => add({ type: 'warning', title, message }),
    info: (title, message) => add({ type: 'info', title, message }),
    remove,
};

export function useToast() {
    return { toasts: state.toasts, toast };
}