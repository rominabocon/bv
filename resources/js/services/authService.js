import axios from 'axios';

const authClient = axios.create({
    baseURL: '/api',
});

const authService = {
    async login(email, password) {
        const response = await authClient.post('/auth/login', { email, password });
        const { token, user } = response.data;

        localStorage.setItem('auth_token', token);
        localStorage.setItem('auth_user', JSON.stringify(user));

        return user;
    },
    async logout() {
        const token = localStorage.getItem('auth_token');
        if (token) {
            await authClient.post(
                '/auth/logout',
                {},
                {
                    headers: {
                        Authorization: `Bearer ${token}`,
                    },
                }
            );
        }
        localStorage.removeItem('auth_token');
        localStorage.removeItem('auth_user');
    },
    getUser() {
        const stored = localStorage.getItem('auth_user');
        return stored ? JSON.parse(stored) : null;
    },
};

export default authService;
