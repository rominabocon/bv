import React, { useEffect, useMemo, useState } from 'react';
import { useNavigate } from 'react-router-dom';
import apiClient from '../services/apiClient';

const healthBadge = {
    healthy: 'bg-emerald-500 text-white',
    monitor: 'bg-yellow-400 text-slate-900',
    at_risk: 'bg-red-500 text-white',
};

export default function ClientList() {
    const navigate = useNavigate();
    const [clients, setClients] = useState([]);
    const [loading, setLoading] = useState(true);
    const [error, setError] = useState('');
    const [query, setQuery] = useState('');
    const [sortKey, setSortKey] = useState('health');
    const [sortDir, setSortDir] = useState('asc');

    useEffect(() => {
        const fetchClients = async () => {
            setLoading(true);
            setError('');
            try {
                const response = await apiClient.get('/clients');
                const rows = response.data ?? [];
                const withContact = await Promise.all(
                    rows.map(async (client) => {
                        try {
                            const detail = await apiClient.get(`/clients/${client.id}`);
                            const latestEmail = detail.data?.recent_emails?.[0];
                            return {
                                ...client,
                                last_contact: latestEmail?.sent_at ?? null,
                            };
                        } catch (err) {
                            return { ...client, last_contact: null };
                        }
                    })
                );
                setClients(withContact);
            } catch (err) {
                setError('Unable to load clients.');
            } finally {
                setLoading(false);
            }
        };

        fetchClients();
    }, []);

    const sortedClients = useMemo(() => {
        const filtered = clients.filter((client) =>
            client.name?.toLowerCase().includes(query.toLowerCase())
        );

        const sorted = [...filtered].sort((a, b) => {
            const dir = sortDir === 'asc' ? 1 : -1;
            if (sortKey === 'hours') {
                return dir * ((a.hours_this_month ?? 0) - (b.hours_this_month ?? 0));
            }
            const aScore = a.latest_health_score?.overall_score ?? 0;
            const bScore = b.latest_health_score?.overall_score ?? 0;
            return dir * (aScore - bScore);
        });

        return sorted;
    }, [clients, query, sortKey, sortDir]);

    const toggleSort = (key) => {
        if (sortKey === key) {
            setSortDir(sortDir === 'asc' ? 'desc' : 'asc');
        } else {
            setSortKey(key);
            setSortDir('asc');
        }
    };

    const formatCurrency = (value) =>
        new Intl.NumberFormat('en-US', { style: 'currency', currency: 'USD' }).format(value ?? 0);

    return (
        <div className="space-y-6">
            <div className="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
                <div>
                    <h1 className="text-2xl font-semibold text-slate-900">Clients</h1>
                    <p className="text-slate-600">Monitor client health and utilization.</p>
                </div>
                <input
                    type="text"
                    value={query}
                    onChange={(event) => setQuery(event.target.value)}
                    placeholder="Search clients..."
                    className="w-full rounded-lg border border-slate-200 px-3 py-2 text-sm focus:border-[#3E81FF] focus:outline-none md:w-64"
                />
            </div>

            {error && <div className="rounded-xl bg-red-50 px-4 py-3 text-sm text-red-600">{error}</div>}

            <div className="overflow-hidden rounded-2xl border border-slate-100 bg-white shadow-sm">
                <table className="min-w-full text-sm">
                    <thead className="bg-slate-50 text-xs uppercase text-slate-500">
                        <tr>
                            <th className="px-4 py-3 text-left">Client</th>
                            <th className="px-4 py-3 text-left">
                                <button
                                    type="button"
                                    onClick={() => toggleSort('health')}
                                    className="flex items-center gap-2"
                                >
                                    Health Score
                                </button>
                            </th>
                            <th className="px-4 py-3 text-left">MRR</th>
                            <th className="px-4 py-3 text-left">
                                <button
                                    type="button"
                                    onClick={() => toggleSort('hours')}
                                    className="flex items-center gap-2"
                                >
                                    Hours This Month
                                </button>
                            </th>
                            <th className="px-4 py-3 text-left">Open Alerts</th>
                            <th className="px-4 py-3 text-left">Last Contact</th>
                            <th className="px-4 py-3 text-left">Actions</th>
                        </tr>
                    </thead>
                    <tbody className="divide-y divide-slate-100">
                        {loading ? (
                            <tr>
                                <td className="px-4 py-6 text-center text-slate-500" colSpan={7}>
                                    Loading clients...
                                </td>
                            </tr>
                        ) : sortedClients.length === 0 ? (
                            <tr>
                                <td className="px-4 py-6 text-center text-slate-500" colSpan={7}>
                                    No clients found.
                                </td>
                            </tr>
                        ) : (
                            sortedClients.map((client) => {
                                const label = client.latest_health_score?.health_label ?? 'monitor';
                                const score = client.latest_health_score?.overall_score ?? 0;
                                return (
                                    <tr key={client.id} className="hover:bg-slate-50">
                                        <td className="px-4 py-4 font-medium text-slate-900">{client.name}</td>
                                        <td className="px-4 py-4">
                                            <div className="flex items-center gap-2">
                                                <span className={`rounded-full px-2 py-1 text-xs font-semibold ${healthBadge[label] ?? 'bg-slate-200 text-slate-700'}`}>
                                                    {label.replace('_', ' ')}
                                                </span>
                                                <span className="text-slate-700">{Number(score).toFixed(0)}</span>
                                            </div>
                                        </td>
                                        <td className="px-4 py-4 text-slate-700">{formatCurrency(client.monthly_rate)}</td>
                                        <td className="px-4 py-4 text-slate-700">{client.hours_this_month ?? 0}</td>
                                        <td className="px-4 py-4 text-slate-700">{client.open_alerts_count ?? 0}</td>
                                        <td className="px-4 py-4 text-slate-600">
                                            {client.last_contact ? new Date(client.last_contact).toLocaleDateString() : '—'}
                                        </td>
                                        <td className="px-4 py-4">
                                            <button
                                                onClick={() => navigate(`/clients/${client.id}`)}
                                                className="rounded-lg border border-slate-200 px-3 py-1 text-xs font-semibold text-slate-700 hover:bg-slate-100"
                                            >
                                                View
                                            </button>
                                        </td>
                                    </tr>
                                );
                            })
                        )}
                    </tbody>
                </table>
            </div>
        </div>
    );
}
