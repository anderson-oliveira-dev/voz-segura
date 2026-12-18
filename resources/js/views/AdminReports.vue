<template>
    <div class="container py-5">
        <div v-if="!credentials" class="card shadow-sm mx-auto" style="max-width: 420px">
            <div class="card-body p-4">
                <h2 class="h5 mb-3">
                    <i class="bi bi-lock me-2 text-primary"></i>
                    Painel administrativo
                </h2>
                <p class="text-muted small mb-4">
                    Acesso restrito. As credenciais ficam apenas na memória do navegador.
                </p>

                <div v-if="loginError" class="alert alert-danger py-2 small">
                    <i class="bi bi-exclamation-triangle me-1"></i>{{ loginError }}
                </div>

                <form @submit.prevent="login">
                    <div class="mb-3">
                        <label class="form-label">Usuário</label>
                        <input
                            v-model="userInput"
                            type="text"
                            class="form-control"
                            autocomplete="username"
                            required
                        />
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Senha</label>
                        <input
                            v-model="passInput"
                            type="password"
                            class="form-control"
                            autocomplete="current-password"
                            required
                        />
                    </div>
                    <button class="btn btn-primary w-100" :disabled="loggingIn">
                        <span v-if="loggingIn" class="spinner-border spinner-border-sm me-2"></span>
                        Entrar
                    </button>
                </form>
            </div>
        </div>

        <div v-else>
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="h4 mb-0">
                    <i class="bi bi-list-check me-2 text-primary"></i>
                    Denúncias
                </h2>
                <small class="text-muted">{{ total }} registro(s)</small>
            </div>
            <button class="btn btn-outline-secondary btn-sm" @click="logout">
                <i class="bi bi-box-arrow-right me-1"></i>Sair
            </button>
        </div>

        <div v-if="loadError" class="alert alert-danger">
            <i class="bi bi-exclamation-triangle me-1"></i>{{ loadError }}
        </div>

        <div class="card shadow-sm">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Protocolo</th>
                            <th>Categoria</th>
                            <th>Local</th>
                            <th>Status</th>
                            <th>Criada em</th>
                            <th class="text-end">Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-if="loading">
                            <td colspan="6" class="text-center py-4">
                            <div class="spinner-border spinner-border-sm text-primary"></div>
                            </td>
                        </tr>
                        <tr v-else-if="!reports.length">
                            <td colspan="6" class="text-center py-4 text-muted">Nenhuma denúncia.</td>
                        </tr>
                        <template v-else>
                            <tr v-for="r in reports" :key="r.protocol">
                                <td><code>{{ r.protocol }}</code></td>
                                <td>{{ categoryLabel(r.category) }}</td>
                                <td>
                                    <template v-if="r.city || r.neighborhood">
                                        {{ [r.neighborhood, r.city].filter(Boolean).join(', ') }}
                                    </template>
                                    <span v-else class="text-muted">—</span>
                                </td>
                                <td>
                                    <span class="badge" :class="statusMeta(r.status).badge">
                                        {{ statusMeta(r.status).label }}
                                    </span>
                                </td>
                                <td class="small text-muted">{{ formatDate(r.created_at) }}</td>
                                <td class="text-end">
                                    <button
                                        class="btn btn-sm btn-outline-primary me-1"
                                        v-tooltip="'Ver detalhes'"
                                        @click="openDetails(r)"
                                    >
                                        <i class="bi bi-eye"></i>
                                    </button>
                                    <button
                                        class="btn btn-sm btn-outline-danger me-1"
                                        v-tooltip="'Gerar PDF'"
                                        @click="openPdf(r)"
                                    >
                                        <i class="bi bi-file-earmark-pdf"></i>
                                    </button>
                                    <select
                                        class="form-select form-select-sm d-inline-block"
                                        style="width: auto"
                                        v-tooltip="'Alterar status'"
                                        :value="r.status"
                                        :disabled="updatingProtocol === r.protocol"
                                        @change="onStatusChange(r, $event)"
                                    >
                                        <option value="recebido">Recebido</option>
                                        <option value="encaminhado">Encaminhado</option>
                                        <option value="concluido">Concluído</option>
                                    </select>
                                </td>
                            </tr>
                        </template>
                    </tbody>
                </table>
            </div>
        </div>

        <nav v-if="lastPage > 1" class="mt-3 d-flex justify-content-center">
            <ul class="pagination pagination-sm mb-0">
                <li class="page-item" :class="{ disabled: page <= 1 }">
                    <button class="page-link" @click="goTo(page - 1)" :disabled="page <= 1">
                        Anterior
                    </button>
                </li>
                <li class="page-item disabled">
                    <span class="page-link">{{ page }} / {{ lastPage }}</span>
                </li>
                <li class="page-item" :class="{ disabled: page >= lastPage }">
                    <button class="page-link" @click="goTo(page + 1)" :disabled="page >= lastPage">
                        Próxima
                    </button>
                </li>
            </ul>
        </nav>
        </div>

        <div v-if="selected" class="modal-backdrop show" @click="closeDetails"></div>
        <div v-if="selected" class="modal show d-block" tabindex="-1" role="dialog">
            <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title"><code>{{ selected.protocol }}</code></h5>
                        <button type="button" class="btn-close" @click="closeDetails"></button>
                    </div>
                    <div class="modal-body">
                        <p class="mb-2"><strong>Categoria:</strong> {{ categoryLabel(selected.category) }}</p>
                        <p class="mb-2">
                            <strong>Status:</strong>
                            <span class="badge" :class="statusMeta(selected.status).badge">
                                {{ statusMeta(selected.status).label }}
                            </span>
                        </p>
                        <p class="mb-2" v-if="selected.city || selected.neighborhood">
                            <strong>Local:</strong>
                            {{ [selected.neighborhood, selected.city].filter(Boolean).join(', ') }}
                        </p>
                        <p class="mb-2"><strong>Criada em:</strong> {{ formatDate(selected.created_at) }}</p>
                        <hr />
                        <p class="mb-0" style="white-space: pre-wrap">{{ selected.content }}</p>
                    </div>
                    <div class="modal-footer">
                        <button class="btn btn-secondary" @click="closeDetails">Fechar</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref } from 'vue';
import api, { basicAuthHeader } from '../services/api';

import { useToast } from '../composables/useToast';
import { useConfirm } from '../composables/useConfirm';

const { toast } = useToast();
const { confirm } = useConfirm();

const CATEGORY_LABELS = {
    violencia_domestica: 'Violência doméstica',
    furto: 'Furto',
    roubo: 'Roubo',
    trafico: 'Tráfico',
    outros: 'Outros',
};

const STATUS_META = {
    recebido:    { label: 'Recebido',    badge: 'bg-secondary' },
    encaminhado: { label: 'Encaminhado', badge: 'bg-warning text-dark' },
    concluido:   { label: 'Concluído',   badge: 'bg-success' },
};

const categoryLabel = (v) => CATEGORY_LABELS[v] || v || '—';
const statusMeta = (v) =>
    STATUS_META[v] || { label: v || '—', badge: 'bg-light text-dark' };

function formatDate(iso) {
    if (!iso) return '—';
    try { return new Date(iso).toLocaleString('pt-BR'); } catch { return iso; }
}

const credentials = ref(null);

const userInput = ref('');
const passInput = ref('');
const loggingIn = ref(false);
const loginError = ref('');

const reports = ref([]);
const page = ref(1);
const lastPage = ref(1);
const total = ref(0);
const loading = ref(false);
const loadError = ref('');
const updatingProtocol = ref(null);
const selected = ref(null);

function authHeaders() {
    const c = credentials.value;
    return c ? { Authorization: basicAuthHeader(c.user, c.pass) } : {};
}

async function login() {
    loggingIn.value = true;
    loginError.value = '';
    try {
        const headers = { Authorization: basicAuthHeader(userInput.value, passInput.value) };
        await api.get('/admin/reports', { headers, params: { per_page: 1 } });
        credentials.value = { user: userInput.value, pass: passInput.value };
        passInput.value = '';
        page.value = 1;
        await load();
    } catch (e) {
        loginError.value =
        e.status === 401 ? 'Credenciais inválidas.' : (e.data?.message || 'Erro ao entrar.');
    } finally {
        loggingIn.value = false;
    }
}

function logout() {
    credentials.value = null;
    reports.value = [];
    selected.value = null;
    loginError.value = '';
}

async function load() {
    if (!credentials.value) return;
    loading.value = true;
    loadError.value = '';
    try {
        const { data } = await api.get('/admin/reports', {
            headers: authHeaders(),
            params: { page: page.value, per_page: 20 },
        });
        reports.value = data.data ?? [];
        page.value = data.current_page ?? 1;
        lastPage.value = data.last_page ?? 1;
        total.value = data.total ?? reports.value.length;
    } catch (e) {
        if (e.status === 401) {
            logout();
            loginError.value = 'Sessão expirada. Entre novamente.';
        } else {
            loadError.value = e.data?.message || 'Erro ao carregar denúncias.';
        }
    } finally {
        loading.value = false;
    }
}

function goTo(p) {
    if (p < 1 || p > lastPage.value) return;
    page.value = p;
    load();
}

async function openPdf(report) {
    try {
        const response = await api.get(`/admin/reports/${report.protocol}/pdf`, {
            headers: authHeaders(),
            responseType: 'blob',
        });
        const blob = new Blob([response.data], { type: 'application/pdf' });
        const url = URL.createObjectURL(blob);
        window.open(url, '_blank', 'noopener');
        setTimeout(() => URL.revokeObjectURL(url), 60000);
    } catch (e) {
        toast.error('Não foi possível gerar o PDF', e.data?.message || 'Tente novamente.');
    }
}

async function onStatusChange(report, event) {
    const newStatus = event.target.value;
    if (newStatus === report.status) return;

    const ok = await confirm({
        title: 'Atualizar status',
        message: `Deseja alterar o status de ${report.protocol} para "${newStatus}"?`,
        confirmText: 'Atualizar',
        cancelText: 'Cancelar',
    });

    if (!ok) {
        event.target.value = report.status;
        return;
    }

    updatingProtocol.value = report.protocol;
    try {
        const { data } = await api.patch(
            `/admin/reports/${report.protocol}/status`,
            { status: newStatus },
            { headers: authHeaders() }
        );
        report.status = data.status;
        report.updated_at = data.updated_at;
        toast.success('Status atualizado', `${report.protocol} → ${data.status}`);
    } catch (e) {
        if (e.status === 401) {
            logout();
            loginError.value = 'Sessão expirada. Entre novamente.';
        } else {
            toast.error('Erro ao atualizar', e.data?.message || 'Tente novamente.');
            load();
        }
    } finally {
        updatingProtocol.value = null;
    }
}

function openDetails(r) { selected.value = r; }
function closeDetails() { selected.value = null; }
</script>