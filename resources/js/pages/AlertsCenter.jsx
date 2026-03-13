import React, { useEffect, useMemo, useState } from 'react';
import apiClient from '../services/apiClient';
import { useAuth } from '../hooks/useAuth';

const severityOptions = ['all', 'critical', 'high', 'medium', 'low'];
const severityBadge = {
    critical: 'bg-red-600 text-white',
    high: 'bg-orange-500 text-white',
    medium: 'bg-yellow-400 text-slate-900',
    low: 'bg-slate-200 text-slate-700',
};

export default function AlertsCenter() {
    const { isAdmin } = useAuth();
    const [alerts, setAlerts] = useState([]);
    const [dismissed, setDismissed] = useState([]);
    const [clients, setClients] = useState([]);
    const [members, setMembers] = useState([]);
    const [severity, setSeverity] = useState('all');
    const [clientFilter, setClientFilter] = useState('');
    const [loading, setLoading] = useState(true);
    const [error, setError] = useState('');

    const fetchAlerts = async () => {
        setLoading(true);
        setError('');
        try {
            const [alertsRes, dismissedRes, clientsRes, membersRes] = await Promise.all([
                apiClient.get('/alerts'),
                apiClient.get('/alerts/history'),
                apiClient.get('/clients'),
                apiClient.get('/team-members'),
            ]);

            setAlerts(alertsRes.data ?? []);
            setDismissed(dismissedRes.data ?? []);
            setClients(clientsRes.data ?? []);
            setMembers(membersRes.data ?? []);
        } catch (err) {
            setError('Unable to load alerts.');
        } finally {
            setLoading(false);
        }
    };

    useEffect(() => {
        fetchAlerts();
    }, []);

    const clientLookup = useMemo(() => {
        return clients.reduce((acc, client) => {
            acc[client.id] = client;
            return acc;
        }, {});
    }, [clients]);

    const memberLookup = useMemo(() => {
        return members.reduce((acc, member) => {
            acc[member.id] = member;
            return acc;
        }, {});
    }, [members]);

    const counts = useMemo(() => {
        return alerts.reduce(
            (acc, alert) => {
                acc.total += 1;
                acc[alert.severity] = (acc[alert.severity] ?? 0) + 1;
                return acc;
            },
            { total: 0 }
        );
    }, [alerts]);

    const filteredAlerts = useMemo(() => {
        return alerts.filter((alert) => {
            if (severity !== 'all' && alert.severity !== severity) return false;
            if (clientFilter && alert.client_id !== clientFilter) return false;
            return true;
        });
    }, [alerts, severity, clientFilter]);

    const dismissAlert = async (id) => {
        try {
            await apiClient.put(`/alerts/${id}/dismiss`);
            await fetchAlerts();
        } catch (err) {
            setError('Unable to dismiss alert.');
        }
    };

    const timeSince = (dateString) => {
        if (!dateString) return '—';
        const diffMs = Date.now() - new Date(dateString).getTime();
        const minutes = Math.floor(diffMs / 60000);
        if (minutes < 60) return `${minutes}m ago`;
        const hours = Math.floor(minutes / 60);
        if (hours < 24) return `${hours}h ago`;
        const days = Math.floor(hours / 24);
        return `${days}d ago`;
    };

    return (
        <div className="space-y-6">
            <div>
                <h1 className="text-2xl font-semibold text-slate-900">Alerts Center</h1>
                <p className="text-slate-600">Manage active and recently dismissed alerts.</p>
            </div>

            {error && <div className="rounded-xl bg-red-50 px-4 py-3 text-sm text-red-600">{error}</div>}

            <div className="grid gap-4 md:grid-cols-5">
                {severityOptions.filter((option) => option !== 'all').map((level) => (
                    <div key={level} className="rounded-2xl border border-slate-100 bg-white p-4 shadow-sm">
                        <p className="text-xs uppercase text-slate-500">{level}</p>
                        <p className="mt-2 text-xl font-semibold text-slate-900">{counts[level] ?? 0}</p>
                    </div>
                ))}
            </div>

            <div className="flex flex-wrap gap-3">
                {severityOptions.map((option) => (
                    <button
                        key={option}
                        onClick={() => setSeverity(option)}
                        className={`rounded-full px-4 py-2 text-sm font-semibold ${
                            severity === option ? 'bg-[#4972FF] text-white' : 'bg-white text-slate-600'
                        } border border-slate-200`}
                    >
                        {option === 'all' ? 'All' : option.toUpperCase()}
                    </button>
                ))}
                <select
                    value={clientFilter}
                    onChange={(event) => setClientFilter(event.target.value)}
                    className="rounded-full border border-slate-200 bg-white px-4 py-2 text-sm text-slate-600"
                >
                    <option value="">All Clients</option>
                    {clients.map((client) => (
                        <option key={client.id} value={client.id}>
                            {client.name}
                        </option>
                    ))}
                </select>
            </div>

            <div className="grid gap-4">
                {loading ? (
                    <div className="rounded-2xl bg-white p-6 shadow-sm">Loading alerts...</div>
                ) : filteredAlerts.length === 0 ? (
                    <div className="rounded-2xl bg-white p-6 text-sm text-slate-500 shadow-sm">
                        No alerts match the current filters.
                    </div>
                ) : (
                    filteredAlerts.map((alert) => (
                        <div key={alert.id} className="rounded-2xl border border-slate-100 bg-white p-4 shadow-sm">
                            <div className="flex flex-wrap items-center justify-between gap-2">
                                <span className={`rounded-full px-3 py-1 text-xs font-semibold ${severityBadge[alert.severity] ?? 'bg-slate-200 text-slate-700'}`}>
                                    {alert.severity?.toUpperCase()}
                                </span>
                                <span className="text-xs text-slate-500">{timeSince(alert.triggered_at)}</span>
                            </div>
                            <p className="mt-3 text-sm font-semibold text-slate-900">{alert.type}</p>
                            <p className="mt-1 text-sm text-slate-600">{alert.description}</p>
                            <div className="mt-3 flex flex-wrap gap-3 text-xs text-slate-500">
                                {alert.client_id && clientLookup[alert.client_id] ? (
                                    <span>Client: {clientLookup[alert.client_id]?.name}</span>
                                ) : null}
                                {alert.member_id && memberLookup[alert.member_id] ? (
                                    <span>Team member: {memberLookup[alert.member_id]?.name}</span>
                                ) : null}
                            </div>
                            {isAdmin && (
                                <button
                                    onClick={() => dismissAlert(alert.id)}
                                    className="mt-4 rounded-lg border border-slate-200 px-3 py-1 text-xs font-semibold text-slate-600 hover:bg-slate-100"
                                >
                                    Dismiss
                                </button>
                            )}
                        </div>
                    ))
                )}
            </div>

            <div className="rounded-2xl border border-slate-100 bg-white p-4 shadow-sm">
                <h2 className="text-lg font-semibold text-slate-900">Dismissed Today</h2>
                <div className="mt-4 space-y-3">
                    {dismissed.length === 0 ? (
                        <p className="text-sm text-slate-500">No dismissed alerts today.</p>
                    ) : (
                        dismissed.map((alert) => (
                            <div key={alert.id} className="rounded-xl border border-slate-100 p-3">
                                <div className="flex items-center justify-between">
                                    <span className={`rounded-full px-2 py-1 text-xs font-semibold ${severityBadge[alert.severity] ?? 'bg-slate-200 text-slate-700'}`}>
                                        {alert.severity?.toUpperCase()}
                                    </span>
                                    <span className="text-xs text-slate-500">{alert.dismissed_at?.slice(0, 10)}</span>
                                </div>
                                <p className="mt-2 text-sm text-slate-700">{alert.description}</p>
                            </div>
                        ))
                    )}
                </div>
            </div>
        </div>
    );
}
