<template>
    <div class="home-hero" :style="heroStyle">
        <div class="container py-5" style="max-width: 640px">
            <div class="hero-content">
                <div class="text-center mb-4">
                    <i class="bi bi-shield-lock-fill display-1 text-primary"></i>
                    <h1 class="h3 mt-3 mb-2">Voz Segura</h1>
                    <p class="text-muted mb-0">
                        Canal de denúncias anônimas. Nenhum IP ou cookie de sessão é registrado.
                    </p>
                </div>

                <div class="card shadow-sm mb-3">
                    <div class="card-body p-4">
                        <h2 class="h6 mb-3">
                            <i class="bi bi-search me-2 text-primary"></i>
                            Consultar protocolo
                        </h2>
                        <form @submit.prevent="search" novalidate>
                            <div class="mb-3">
                                <input
                                    v-model="protocol"
                                    type="text"
                                    class="form-control form-control-lg text-uppercase text-center"
                                    :class="{ 'is-invalid': touched && !isValid }"
                                    maxlength="8"
                                    placeholder="XXXXXXXX"
                                    style="letter-spacing: 0.3em; font-family: monospace"
                                    autocomplete="off"
                                    @input="onInput"
                                />
                                <div v-if="touched && !isValid" class="invalid-feedback">
                                    O protocolo deve ter exatamente 8 letras ou números.
                                </div>
                            </div>
                            <button type="submit" class="btn btn-primary w-100" :disabled="!isValid">
                                <i class="bi bi-search me-2"></i>Consultar
                            </button>
                        </form>
                    </div>
                </div>

                <div class="text-center text-muted my-3">
                    <small>ou</small>
                </div>

                <div class="d-grid">
                    <router-link to="/denunciar" class="btn btn-outline-primary btn-lg">
                        <i class="bi bi-pencil-square me-2"></i>
                        Fazer nova denúncia
                    </router-link>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, computed } from 'vue';
import { useRouter } from 'vue-router';
import homeBg from '../../images/background.jpeg';

const heroStyle = {
    '--home-bg': `url('${homeBg}')`,
};

const router = useRouter();
const protocol = ref('');
const touched = ref(false);

const isValid = computed(() => /^[A-Za-z0-9]{8}$/.test(protocol.value));

function onInput(event) {
    const clean = event.target.value.replace(/[^A-Za-z0-9]/g, '').toUpperCase();
    protocol.value = clean.slice(0, 8);
    event.target.value = protocol.value;
    touched.value = true;
}

function search() {
    touched.value = true;
    if (!isValid.value) return;
    router.push({ name: 'ReportStatus', params: { protocol: protocol.value } });
}
</script>

<style scoped>
.home-hero {
    position: relative;
    overflow: hidden;
    min-height: calc(100vh - 160px);
    background: var(--bs-body-bg);
}

.home-hero::before {
    content: '';
    position: absolute;
    inset: -20px;
    background-image: var(--home-bg);
    background-size: cover;
    background-position: center;
    filter: blur(10px);
    z-index: 0;
}

.home-hero::after {
    content: '';
    position: absolute;
    inset: 0;
    background: rgba(255, 255, 255, 0.3);
    z-index: 1;
}

.home-hero > * {
    position: relative;
    z-index: 2;
}

.hero-content {
    background-color: rgba(var(--bs-body-bg-rgb), 0.85);
    backdrop-filter: blur(8px);
    -webkit-backdrop-filter: blur(8px);
    border-radius: 1rem;
    padding: 2rem;
    box-shadow: 0 0.5rem 1.5rem rgba(0, 0, 0, 0.15);
}

@media (max-width: 576px) {
    .hero-content {
        padding: 1.25rem;
    }
}
</style>

<style>
[data-bs-theme="dark"] .home-hero::after {
    background: rgba(0, 0, 0, 0.2);
}
</style>