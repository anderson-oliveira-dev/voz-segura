<template>
    <div class="container py-5" style="max-width: 720px">
        <div class="card shadow-sm">
            <div class="card-body p-4">
                <h2 class="h4 mb-3">
                    <i class="bi bi-shield-check me-2 text-primary"></i>
                    Nova denúncia
                </h2>
                <p class="text-muted small mb-4">
                    <i class="bi bi-incognito me-1"></i>
                    Você não precisa se identificar. Nenhum IP ou cookie de sessão é registrado.
                </p>

                <div v-if="generalError" class="alert alert-danger" role="alert">
                    <i class="bi bi-exclamation-triangle me-2"></i>{{ generalError }}
                </div>

                <form @submit.prevent="submit" novalidate>
                    <div class="mb-3">
                        <label for="category" class="form-label">
                            Categoria <span class="text-danger">*</span>
                        </label>
                            <select
                                id="category"
                                v-model="form.category"
                                class="form-select"
                                :class="{ 'is-invalid': errors.category }"
                                required
                            >
                            <option value="" disabled>Selecione...</option>
                            <option v-for="c in categories" :key="c.value" :value="c.value">
                                {{ c.label }}
                            </option>
                        </select>
                        <div v-if="errors.category" class="invalid-feedback">{{ errors.category }}</div>
                    </div>

                    <div class="mb-3">
                        <label for="content" class="form-label">
                            Descrição <span class="text-danger">*</span>
                        </label>
                        <textarea
                            id="content"
                            v-model="form.content"
                            class="form-control"
                            :class="{ 'is-invalid': errors.content }"
                            rows="6"
                            maxlength="2000"
                            required
                        ></textarea>
                        <div v-if="errors.content" class="invalid-feedback">{{ errors.content }}</div>
                        <div class="form-text d-flex justify-content-between">
                            <span>Mínimo 20 caracteres.</span>
                            <span :class="{ 'text-danger': form.content.length > 2000 }">
                                {{ form.content.length }}/2000
                            </span>
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="city" class="form-label">Cidade (opcional)</label>
                            <input
                                id="city"
                                v-model="form.city"
                                type="text"
                                class="form-control"
                                :class="{ 'is-invalid': errors.city }"
                                maxlength="100"
                            />
                            <div v-if="errors.city" class="invalid-feedback">{{ errors.city }}</div>
                        </div>
                        <div class="col-md-6">
                            <label for="neighborhood" class="form-label">Bairro (opcional)</label>
                            <input
                                id="neighborhood"
                                v-model="form.neighborhood"
                                type="text"
                                class="form-control"
                                :class="{ 'is-invalid': errors.neighborhood }"
                                maxlength="100"
                            />
                            <div v-if="errors.neighborhood" class="invalid-feedback">
                                {{ errors.neighborhood }}
                            </div>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary w-100" :disabled="submitting">
                        <span v-if="submitting" class="spinner-border spinner-border-sm me-2"></span>
                        <i v-else class="bi bi-send me-2"></i>
                        {{ submitting ? 'Enviando...' : 'Enviar denúncia' }}
                    </button>
                </form>
            </div>
        </div>
    </div>
</template>

<script setup>
import { reactive, ref, onMounted } from 'vue';
import { useRouter } from 'vue-router';
import api from '../services/api';

import { useToast } from '../composables/useToast';
const { toast } = useToast();

const router = useRouter();

const LABELS = {
    violencia_domestica: 'Violência doméstica',
    furto: 'Furto',
    roubo: 'Roubo',
    trafico: 'Tráfico',
    outros: 'Outros',
};

const categories = ref(
    Object.entries(LABELS).map(([value, label]) => ({ value, label }))
);

const form = reactive({
    category: '',
    content: '',
    city: '',
    neighborhood: '',
});

const errors = reactive({});
const submitting = ref(false);
const generalError = ref('');

function clearErrors() {
    Object.keys(errors).forEach((k) => delete errors[k]);
    generalError.value = '';
}

function validateClient() {
    clearErrors();
    let ok = true;

    if (!form.category) {
        errors.category = 'Selecione uma categoria.';
        ok = false;
    }
    if (!form.content || form.content.length < 20) {
        errors.content = 'A descrição deve ter entre 20 e 2000 caracteres.';
        ok = false;
    } else if (form.content.length > 2000) {
        errors.content = 'A descrição deve ter no máximo 2000 caracteres.';
        ok = false;
    }
    return ok;
}

async function submit() {
    if (!validateClient()) return;
    submitting.value = true;
    generalError.value = '';

    try {
        const payload = { category: form.category, content: form.content };
        if (form.city) payload.city = form.city;
        if (form.neighborhood) payload.neighborhood = form.neighborhood;

        const { data } = await api.post('/reports', payload);
        router.push({ name: 'ReportStatus', params: { protocol: data.protocol } });
    } catch (e) {
        if (e.status === 422 && e.data?.errors) {
            Object.entries(e.data.errors).forEach(([field, msgs]) => {
                errors[field] = Array.isArray(msgs) ? msgs[0] : msgs;
            });
        } else {
            generalError.value =
                e.data?.message || 'Não foi possível enviar. Tente novamente.';

            toast.error('Não foi possível enviar', e.data?.message || 'Tente novamente.');
        }
    } finally {
        submitting.value = false;
    }
}

onMounted(async () => {
    try {
        const { data } = await api.get('/categories');
        if (Array.isArray(data.categories) && data.categories.length) {
            categories.value = data.categories.map((value) => ({
                value,
                label: LABELS[value] || value,
            }));
        }
    } catch {
        // fallback silencioso: mantém a lista hardcoded
    }
});
</script>