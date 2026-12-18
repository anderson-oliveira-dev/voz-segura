import axios from 'axios';

const api = axios.create({
    baseURL: import.meta.env.VITE_API_BASE_URL || '/api',
    headers: {
        'Accept': 'application/json',
        'Content-Type': 'application/json',
        'X-Requested-With': 'XMLHttpRequest',
    },
    withCredentials: true,
    withXSRFToken: true,
});

api.interceptors.response.use(
    (response) => response,
    (error) => {
        if (error.response && error.response.status === 401) {
            // redirect logic optional
        }
        return Promise.reject({
            status: error.response?.status ?? 0,
            data: error.response?.data ?? null,
            message:
                error.response?.data?.message ||
                error.message ||
                'Erro de rede',
        });
    }
);

export function basicAuthHeader(user, pass) {
    const bytes = new TextEncoder().encode(`${user}:${pass}`);
    const binary = Array.from(bytes, (b) => String.fromCharCode(b)).join('');
    return 'Basic ' + btoa(binary);
}

export default api;