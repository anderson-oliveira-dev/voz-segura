import { createRouter, createWebHistory } from 'vue-router'

const routes = [
    {
        path: '/',
        name: 'Home',
        component: () => import('../views/Home.vue'),
    },
    {
        path: '/denunciar',
        name: 'ReportForm',
        component: () => import('../views/ReportForm.vue'),
    },
    {
        path: '/protocolo/:protocol',
        name: 'ReportStatus',
        component: () => import('../views/ReportStatus.vue'),
        props: true,
    },
    {
        path: '/admin',
        name: 'AdminReports',
        component: () => import('../views/AdminReports.vue'),
    },
    {
        path: '/:pathMatch(.*)*',
        name: 'NotFound',
        component: () => import('../views/NotFound.vue'),
    },
]

const router = createRouter({
    history: createWebHistory(),
    routes,
})

export default router