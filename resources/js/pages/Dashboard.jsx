import React, { useCallback, useEffect, useMemo, useState } from 'react';
import { useNavigate } from 'react-router-dom';
import apiClient from '../services/apiClient';
import { useAuth } from '../hooks/useAuth';

const severityOrder = {
    critical: 1,
    high: 2,
    medium: 3,
    low: 4,
};

const severityBadge = {
    critical: 'bg-red-600 text-white',
    high: 'bg-orange-500 text-white',
    medium: 'bg-yellow-400 text-slate-900',
    low: 'bg-slate-200 text-slate-700',
};

const healthBadge = {
    healthy: 'bg-emerald-500 text-white',
    monitor: 'bg-yellow-400 text-slate-900',
    at_risk: 'bg-red-500 text-white',
};

const statCardClass = 'rounded-2xl bg-white p-4 shadow-sm border border-slate-100';

export default function Dashboard() {
    const navigate = useNavigate();
    const { isAdmin } = useAuth();
    const [loading, setLoading] = useState(true);
    const [error, setError] = useState('');
    const [stats, setStats] = useState({
        activeClients: 0,
        openAlerts: 0,
        criticalAlerts: 0,
        mrr: 0,
        sopCompliance: 0,
        overdueTasks: 0,
        teamMembers: 0,
    });
    const [clients, setClients] = useState([]);
    const [alerts, setAlerts] = useState([]);

    const fetchData = useCallback(async () => {
        setLoading(true);
        setError('');

        try {
            const [healthScoresRes, alertsRes, summaryRes, teamRes, clientsRes] = await Promise.all([
                apiClient.get('/kpi/health-scores'),
                apiClient.get('/alerts'),
                apiClient.get('/business-health/summary'),
                apiClient.get('/team-members'),
                apiClient.get('/clients'),
            ]);

            const healthScores = healthScoresRes.data ?? [];
            const alertsData = alertsRes.data ?? [];
            const summary = summaryRes.data ?? {};
            const teamMembers = teamRes.data ?? [];
            const clientRows = clientsRes.data ?? [];

            const severityCounts = alertsData.reduce(
                (acc, alert) => {
                    acc.total += 1;
                    acc[alert.severity] = (acc[alert.severity] ?? 0) + 1;
                    return acc;
                },
                { total: 0 }
            );

            const overdueTasks = alertsData.filter((alert) =>
                String(alert.type ?? '').startsWith('task_overdue')
            ).length;

            const sopAverage = teamMembers.length
                ? teamMembers.reduce((sum, member) => sum + (member.sop_score ?? 0), 0) / teamMembers.length
                : 0;

            setStats({
                activeClients: healthScores.length,
                openAlerts: severityCounts.total,
                criticalAlerts: severityCounts.critical ?? 0,
                mrr: summary.mrr ?? 0,
                sopCompliance: sopAverage,
                overdueTasks,
                teamMembers: teamMembers.length,
            });

            setClients(clientRows);
            setAlerts(alertsData);
        } catch (err) {
            setError('Unable to load dashboard data.');
        } finally {
            setLoading(false);
        }
    }, []);

    useEffect(() => {
        fetchData();
        const interval = setInterval(fetchData, 300000);
        return () => clearInterval(interval);
    }, [fetchData]);

    const sortedClients = useMemo(() => {
        return [...clients].sort((a, b) => {
            const aScore = a.latest_health_score?.overall_score ?? 0;
            const bScore = b.latest_health_score?.overall_score ?? 0;
            return aScore - bScore;
        });
    }, [clients]);

    const alertsSorted = useMemo(() => {
        return [...alerts]
            .sort((a, b) => (severityOrder[a.severity] ?? 99) - (severityOrder[b.severity] ?? 99))
            .slice(0, 10);
    }, [alerts]);

    const clientLookup = useMemo(() => {
        return clients.reduce((acc, client) => {
            acc[client.id] = client;
            return acc;
        }, {});
    }, [clients]);

    const formatCurrency = (value) =>
        new Intl.NumberFormat('en-US', { style: 'currency', currency: 'USD' }).format(value ?? 0);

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

    const dismissAlert = async (id) => {
        try {
            await apiClient.put(`/alerts/${id}/dismiss`);
            fetchData();
        } catch (err) {
            setError('Unable to dismiss alert.');
        }
    };

    return (
        <div className="space-y-8">
            <div className="flex items-center justify-between">
                <div>
                    <h1 className="text-2xl font-semibold text-slate-900">Team Intelligence Platform</h1>
                    <p className="text-slate-600">Executive overview of current client health and operations.</p>
                </div>
                {loading && <span className="text-sm text-slate-500">Refreshing...</span>}
            </div>

            {error && <div className="rounded-xl bg-red-50 px-4 py-3 text-sm text-red-600">{error}</div>}

            <div className="grid gap-4 lg:grid-cols-6">
                {[
                    { label: 'Active Clients', value: stats.activeClients },
                    { label: 'Open Alerts', value: stats.openAlerts, badge: stats.criticalAlerts },
                    { label: 'MRR', value: formatCurrency(stats.mrr) },
                    { label: 'SOP Compliance', value: `${stats.sopCompliance.toFixed(1)}%` },
                    { label: 'Overdue Tasks', value: stats.overdueTasks },
                    { label: 'Team Members Active', value: stats.teamMembers },
                ].map((stat) => (
                    <div key={stat.label} className={statCardClass}>
                        <p className="text-xs uppercase tracking-wide text-slate-500">{stat.label}</p>
                        <div className="mt-2 flex items-center gap-2">
                            <p className="text-xl font-semibold text-slate-900">{stat.value}</p>
                            {stat.badge ? (
                                <span className="rounded-full bg-red-100 px-2 py-0.5 text-xs font-semibold text-red-600">
                                    {stat.badge} critical
                                </span>
                            ) : null}
                        </div>
                    </div>
                ))}
            </div>

            <div className="grid gap-6 lg:grid-cols-[2fr,1fr]">
                <div className="space-y-4">
                    <div className="flex items-center justify-between">
                        <h2 className="text-lg font-semibold text-slate-900">Client Health Grid</h2>
                        <span className="text-sm text-slate-500">Worst health first</span>
                    </div>
                    {loading ? (
                        <div className="grid gap-4 md:grid-cols-2 xl:grid-cols-3">
                            {Array.from({ length: 6 }).map((_, index) => (
                                <div key={index} className="h-32 rounded-2xl bg-white/70" />
                            ))}
                        </div>
                    ) : (
                        <div className="grid gap-4 md:grid-cols-2 xl:grid-cols-3">
                            {sortedClients.map((client) => {
                                const score = client.latest_health_score?.overall_score ?? 0;
                                const label = client.latest_health_score?.health_label ?? 'monitor';
                                return (
                                    <button
                                        key={client.id}
                                        onClick={() => navigate(`/clients/${client.id}`)}
                                        className="rounded-2xl border border-slate-100 bg-white p-4 text-left shadow-sm transition hover:-translate-y-0.5 hover:shadow-md"
                                    >
                                        <div className="flex items-center justify-between">
                                            <h3 className="text-base font-semibold text-slate-900">{client.name}</h3>
                                            <span className={`rounded-full px-2 py-1 text-xs font-semibold ${healthBadge[label] ?? 'bg-slate-200 text-slate-700'}`}>
                                                {label.replace('_', ' ')}
                                            </span>
                                        </div>
                                        <p className="mt-3 text-3xl font-semibold text-slate-900">{Number(score).toFixed(0)}</p>
                                        <div className="mt-3 flex items-center justify-between text-sm text-slate-500">
                                            <span>{client.open_alerts_count ?? 0} open alerts</span>
                                            <span>{client.hours_this_month ?? 0} hrs</span>
                                        </div>
                                    </button>
                                );
                            })}
                        </div>
                    )}
                </div>

                <div className="rounded-2xl border border-slate-100 bg-white p-4 shadow-sm">
                    <div className="flex items-center justify-between">
                        <h2 className="text-lg font-semibold text-slate-900">Active Alerts</h2>
                        <span className="text-xs text-slate-500">Top 10</span>
                    </div>
                    <div className="mt-4 space-y-3">
                        {loading ? (
                            Array.from({ length: 5 }).map((_, index) => (
                                <div key={index} className="h-16 rounded-xl bg-slate-100" />
                            ))
                        ) : alertsSorted.length === 0 ? (
                            <p className="text-sm text-slate-500">No active alerts 🎉</p>
                        ) : (
                            alertsSorted.map((alert) => (
                                <div
                                    key={alert.id}
                                    className={`rounded-xl border border-slate-100 p-3 ${
                                        alert.severity === 'critical'
                                            ? 'bg-red-50'
                                            : alert.severity === 'high'
                                            ? 'bg-orange-50'
                                            : alert.severity === 'medium'
                                            ? 'bg-yellow-50'
                                            : 'bg-slate-50'
                                    }`}
                                >
                                    <div className="flex items-center justify-between">
                                        <span className={`rounded-full px-2 py-0.5 text-xs font-semibold ${severityBadge[alert.severity] ?? 'bg-slate-200 text-slate-700'}`}>
                                            {alert.severity?.toUpperCase()}
                                        </span>
                                        <span className="text-xs text-slate-500">{timeSince(alert.triggered_at)}</span>
                                    </div>
                                    <p className="mt-2 text-sm text-slate-700">{alert.description}</p>
                                    {alert.client_id && clientLookup[alert.client_id] ? (
                                        <p className="mt-1 text-xs text-slate-500">
                                            {clientLookup[alert.client_id]?.name}
                                        </p>
                                    ) : null}
                                    {isAdmin && (
                                        <button
                                            onClick={() => dismissAlert(alert.id)}
                                            className="mt-3 text-xs font-semibold text-slate-600 hover:text-slate-900"
                                        >
                                            Dismiss
                                        </button>
                                    )}
                                </div>
                            ))
                        )}
                    </div>
                </div>
            </div>
        </div>
    );
}
