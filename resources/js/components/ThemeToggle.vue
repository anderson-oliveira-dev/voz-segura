<!-- resources/js/components/ThemeToggle.vue -->
<template>
    <button
        type="button"
        class="btn btn-outline-secondary btn-sm"
        v-tooltip="theme === 'dark' ? 'Mudar para claro' : 'Mudar para escuro'"
        :aria-label="theme === 'dark' ? 'Mudar para claro' : 'Mudar para escuro'"
        @click="toggleTheme"
    >
        <i :class="theme === 'dark' ? 'bi bi-sun-fill' : 'bi bi-moon-stars-fill'"></i>
    </button>
</template>

<script setup>
import { useTheme } from '../composables/useTheme';
const { theme, toggleTheme } = useTheme();
</script>