<template>
    <template v-if="state.visible">
        <div class="modal-backdrop show" @click="handleCancel"></div>
        <div class="modal show d-block" tabindex="-1" role="dialog">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">{{ state.title }}</h5>
                        <button type="button" class="btn-close" @click="handleCancel"></button>
                    </div>
                    <div class="modal-body">
                        <p class="mb-0" style="white-space: pre-wrap">{{ state.message }}</p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" @click="handleCancel">
                            {{ state.cancelText }}
                        </button>
                        <button type="button" class="btn btn-primary" @click="handleConfirm">
                            {{ state.confirmText }}
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </template>
</template>

<script setup>
import { useConfirm } from '../composables/useConfirm';
const { state, handleConfirm, handleCancel } = useConfirm();
</script>