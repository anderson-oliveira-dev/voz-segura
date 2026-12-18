<template>
    <div class="min-vh-100 d-flex flex-column bg-body-tertiary">
        <header class="bg-body border-bottom">
            <div class="container py-3 d-flex align-items-center justify-content-between">
                <router-link
                    to="/"
                    class="navbar-brand d-flex align-items-center gap-2 text-decoration-none m-0"
                >
                    <i class="bi bi-shield-lock-fill fs-3 text-primary"></i>
                    <div>
                        <span class="h5 mb-0 d-block">Voz Segura</span>
                        <small class="text-muted">Denúncias anônimas</small>
                    </div>
                </router-link>

                <div class="d-flex align-items-center gap-2">
                    <router-link to="/" class="btn btn-outline-primary btn-sm">
                        <i class="bi bi-house me-1"></i>
                        <span class="d-none d-sm-inline">Início</span>
                    </router-link>
                    <ThemeToggle />
                </div>
            </div>
        </header>

        <main class="flex-grow-1">
            <router-view />
        </main>

        <footer class="text-center text-muted small py-3">
            <i class="bi bi-incognito me-1"></i>
            Nenhum IP ou cookie de sessão é registrado.
        </footer>

        <ToastContainer />
        <ConfirmDialog />
    </div>
</template>

<script setup>
import ToastContainer from './components/ToastContainer.vue';
import ConfirmDialog from './components/ConfirmDialog.vue';
import ThemeToggle from './components/ThemeToggle.vue';
</script>