<template>
    <div class="toast-container position-fixed bottom-0 end-0 p-3" style="z-index: 1090">
        <div
            v-for="t in toasts"
            :key="t.id"
            class="toast show align-items-center border-0 mb-2"
            :class="`text-bg-${t.type}`"
            role="alert"
            aria-live="assertive"
            aria-atomic="true"
        >
            <div class="d-flex">
                <div class="toast-body">
                    <strong v-if="t.title" class="d-block mb-1">{{ t.title }}</strong>
                    <span>{{ t.message }}</span>
                </div>
                <button
                    type="button"
                    class="btn-close btn-close-white me-2 m-auto"
                    @click="toast.remove(t.id)"
                    aria-label="Fechar"
                ></button>
            </div>
        </div>
    </div>
</template>

<script setup>
import { useToast } from '../composables/useToast';
const { toasts, toast } = useToast();
</script>