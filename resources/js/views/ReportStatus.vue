<template>
    <div class="container py-5" style="max-width: 640px">
        <div v-if="loading" class="text-center py-5">
            <div class="spinner-border text-primary" role="status"></div>
            <p class="mt-3 text-muted">Consultando protocolo...</p>
        </div>

        <div v-else-if="notFound" class="card shadow-sm">
            <div class="card-body text-center p-5">
                <i class="bi bi-search fs-1 text-muted"></i>
                <h2 class="h5 mt-3">Protocolo não encontrado</h2>
                <p class="text-muted">Verifique se o código foi digitado corretamente.</p>
                <div class="d-flex gap-2 justify-content-center">
                    <router-link to="/" class="btn btn-outline-secondary">
                        <i class="bi bi-house me-2"></i>Início
                    </router-link>
                    <router-link to="/denunciar" class="btn btn-primary">
                        <i class="bi bi-pencil-square me-2"></i>Nova denúncia
                    </router-link>
                </div>
            </div>
        </div>

        <div v-else-if="report" class="card shadow-sm">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <h2 class="h5 mb-0">
                        <i class="bi bi-clipboard-check me-2 text-primary"></i>
                        Acompanhamento
                    </h2>
                    <div class="d-flex gap-2">
                        <a
                            :href="`/api/reports/${report.protocol}/pdf`"
                            target="_blank"
                            rel="noopener"
                            class="btn btn-sm btn-outline-danger"
                            v-tooltip="'Gerar PDF'"
                        >
                            <i class="bi bi-file-earmark-pdf"></i>
                        </a>
                        <button
                            class="btn btn-sm btn-outline-secondary"
                            @click="load"
                            :disabled="loading"
                            v-tooltip="'Atualizar'"
                        >
                            <i class="bi bi-arrow-clockwise"></i> Atualizar
                        </button>
                    </div>
                </div>

                <div class="alert alert-light border mb-4">
                    <div class="text-muted small mb-1">Protocolo</div>
                    <div class="d-flex align-items-center gap-2">
                        <code class="fs-4 fw-bold">{{ report.protocol }}</code>
                        <button
                            class="btn btn-sm btn-link p-0"
                            @click="copyProtocol"
                            v-tooltip="copied ? 'Copiado!' : 'Copiar'"
                        >
                            <i :class="copied ? 'bi bi-check-lg text-success' : 'bi bi-clipboard'"></i>
                        </button>
                    </div>
                </div>

                <div class="mb-3">
                    <div class="text-muted small mb-1">Status atual</div>
                    <span class="badge fs-6" :class="statusMeta.badge">
                        <i :class="statusMeta.icon" class="me-1"></i>
                        {{ statusMeta.label }}
                    </span>
                </div>

                <dl class="row mb-0 small">
                    <dt class="col-4 text-muted">Categoria</dt>
                    <dd class="col-8">{{ categoryLabel }}</dd>

                    <template v-if="report.city || report.neighborhood">
                        <dt class="col-4 text-muted">Local</dt>
                        <dd class="col-8">
                            {{ [report.neighborhood, report.city].filter(Boolean).join(', ') }}
                        </dd>
                    </template>

                    <dt class="col-4 text-muted">Enviada em</dt>
                    <dd class="col-8">{{ formatDate(report.created_at) }}</dd>

                    <dt class="col-4 text-muted">Atualizada em</dt>
                    <dd class="col-8">{{ formatDate(report.updated_at) }}</dd>
                </dl>
            </div>
        </div>

        <div class="text-center mt-4">
            <router-link to="/denunciar" class="text-muted small">
                <i class="bi bi-arrow-left me-1"></i>Enviar outra denúncia
            </router-link>
        </div>
    </div>
</template>

<script setup>
import { ref, computed, onMounted, watch } from 'vue';
import { useRoute } from 'vue-router';
import api from '../services/api';

import { useToast } from '../composables/useToast';
const { toast } = useToast();

const route = useRoute();

const report = ref(null);
const loading = ref(false);
const notFound = ref(false);
const copied = ref(false);

const CATEGORY_LABELS = {
    violencia_domestica: 'Violência doméstica',
    furto: 'Furto',
    roubo: 'Roubo',
    trafico: 'Tráfico',
    outros: 'Outros',
};

const STATUS_META = {
    recebido:    { label: 'Recebido',    badge: 'bg-secondary',          icon: 'bi bi-inbox' },
    encaminhado: { label: 'Encaminhado', badge: 'bg-warning text-dark',  icon: 'bi bi-arrow-right-circle' },
    concluido:   { label: 'Concluído',   badge: 'bg-success',            icon: 'bi bi-check-circle' },
};

const categoryLabel = computed(
    () => CATEGORY_LABELS[report.value?.category] || report.value?.category || '—'
);

const statusMeta = computed(
    () =>
        STATUS_META[report.value?.status] || {
            label: report.value?.status || '—',
            badge: 'bg-light text-dark',
            icon: 'bi bi-circle',
        }
);

function formatDate(iso) {
    if (!iso) return '—';
    try { return new Date(iso).toLocaleString('pt-BR'); } catch { return iso; }
}

async function copyProtocol() {
    try {
        await navigator.clipboard.writeText(report.value.protocol);
        copied.value = true;
        setTimeout(() => (copied.value = false), 1500);
    } catch { /* ignora */ }
}

async function load() {
    loading.value = true;
    notFound.value = false;
    try {
        const { data } = await api.get(`/reports/${route.params.protocol}`);
        report.value = data;
    } catch (e) {
        if (e.status === 404) {
            notFound.value = true;
            report.value = null;
            toast.error('Protocolo não encontrado', 'Verifique o código e tente novamente.');
        } else {
            console.error('Erro ao consultar protocolo', e);
        }
    } finally {
        loading.value = false;
    }
}

onMounted(load);
watch(() => route.params.protocol, load);
</script>