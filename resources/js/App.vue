<template>
    <div class="min-vh-100 d-flex flex-column bg-light">
        <header class="bg-white border-bottom">
            <div class="container py-3 d-flex align-items-center gap-2">
                <i class="bi bi-shield-lock-fill fs-3 text-primary"></i>
                <div>
                    <h1 class="h5 mb-0">Voz Segura</h1>
                    <small class="text-muted">Denúncias anônimas</small>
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
    </div>
</template>