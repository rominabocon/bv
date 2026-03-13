import React, { useState } from 'react';
import { NavLink, useNavigate } from 'react-router-dom';
import {
    HomeIcon,
    UsersIcon,
    UserGroupIcon,
    BellAlertIcon,
    ChartBarIcon,
    DocumentTextIcon,
    ArrowPathIcon,
    Cog6ToothIcon,
    Bars3Icon,
    XMarkIcon,
} from '@heroicons/react/24/outline';
import authService from '../services/authService';

const navItems = [
    { label: 'Dashboard', to: '/', icon: HomeIcon },
    { label: 'Clients', to: '/clients', icon: UsersIcon },
    { label: 'Team', to: '/team', icon: UserGroupIcon },
    { label: 'Alerts', to: '/alerts', icon: BellAlertIcon },
    { label: 'Business Health', to: '/business-health', icon: ChartBarIcon },
    { label: 'Reports', to: '/reports', icon: DocumentTextIcon },
    { label: 'Sync', to: '/sync', icon: ArrowPathIcon },
    { label: 'Settings', to: '/settings', icon: Cog6ToothIcon },
];

export default function Layout({ children }) {
    const [open, setOpen] = useState(false);
    const navigate = useNavigate();
    const user = authService.getUser();

    const handleLogout = async () => {
        await authService.logout();
        navigate('/login');
    };

    return (
        <div className="min-h-screen bg-slate-100 text-slate-900">
            <div className="flex">
                <aside
                    className={`fixed inset-y-0 left-0 z-40 w-64 transform bv-gradient text-white shadow-lg transition-transform duration-200 lg:static lg:translate-x-0 ${
                        open ? 'translate-x-0' : '-translate-x-full'
                    }`}
                >
                    <div className="flex h-full flex-col">
                        <div className="flex items-center justify-between border-b border-white/20 px-6 py-5">
                            <div className="flex items-center gap-3">
                                <div className="flex h-10 w-10 items-center justify-center rounded-lg bv-sail text-white">
                                    <span className="font-semibold">BV</span>
                                </div>
                                <div>
                                    <p className="text-sm font-semibold text-white">Bright Vessel</p>
                                    <p className="text-xs text-white/70">Team Intelligence</p>
                                </div>
                            </div>
                            <button
                                className="rounded-md p-2 text-white/70 hover:bg-white/10 lg:hidden"
                                onClick={() => setOpen(false)}
                                aria-label="Close sidebar"
                            >
                                <XMarkIcon className="h-5 w-5" />
                            </button>
                        </div>
                        <nav className="flex-1 space-y-1 px-4 py-6">
                            {navItems.map((item) => {
                                const Icon = item.icon;
                                return (
                                    <NavLink
                                        key={item.to}
                                        to={item.to}
                                        className={({ isActive }) =>
                                            `flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium transition ${
                                                isActive
                                                    ? 'bg-white/20 text-white'
                                                    : 'text-white/80 hover:bg-white/10 hover:text-white'
                                            }`
                                        }
                                    >
                                        <Icon className="h-5 w-5" />
                                        {item.label}
                                    </NavLink>
                                );
                            })}
                        </nav>
                        <div className="border-t border-white/20 px-6 py-4">
                            <p className="text-xs text-white/70">Signed in as</p>
                            <p className="text-sm font-semibold text-white">{user?.name ?? 'User'}</p>
                            <button
                                onClick={handleLogout}
                                className="mt-3 w-full rounded-lg border border-white/30 px-3 py-2 text-sm font-medium text-white hover:bg-white/10"
                            >
                                Logout
                            </button>
                        </div>
                    </div>
                </aside>

                <div className="flex w-full flex-col lg:ml-64">
                    <header className="flex items-center justify-between border-b bg-white px-6 py-4 shadow-sm lg:hidden">
                        <button
                            className="rounded-md p-2 text-slate-600 hover:bg-slate-100"
                            onClick={() => setOpen(true)}
                            aria-label="Open sidebar"
                        >
                            <Bars3Icon className="h-6 w-6" />
                        </button>
                        <span className="text-sm font-semibold text-slate-900">Bright Vessel</span>
                        <span className="text-sm text-slate-500">{user?.name ?? 'User'}</span>
                    </header>
                    <main className="flex-1 p-6 lg:p-10">{children}</main>
                </div>
            </div>
        </div>
    );
}
