import authService from '../services/authService';

export function useAuth() {
    const user = authService.getUser();
    const isAdmin = user?.role === 'admin';

    return { user, isAdmin };
}
