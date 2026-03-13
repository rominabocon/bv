import axios from 'axios';

const apiClient = axios.create({
    baseURL: '/api/v1',
});

apiClient.interceptors.request.use((config) => {
    const token = localStorage.getItem('auth_token');
    if (token) {
        config.headers.Authorization = `Bearer ${token}`;
    }
    return config;
});

apiClient.interceptors.response.use(
    (response) => {
        // Laravel JsonResource wraps in { data: ... } — unwrap so
        // `response.data` gives the actual payload instead of the envelope.
        const payload = response.data;
        if (
            payload !== null &&
            typeof payload === 'object' &&
            !Array.isArray(payload) &&
            !(payload instanceof Blob) &&
            Object.keys(payload).length === 1 &&
            'data' in payload
        ) {
            response.data = payload.data;
        }
        return response;
    },
    (error) => {
        if (error?.response?.status === 401) {
            localStorage.removeItem('auth_token');
            localStorage.removeItem('auth_user');
            window.location.href = '/login';
        }
        return Promise.reject(error);
    }
);

export default apiClient;
