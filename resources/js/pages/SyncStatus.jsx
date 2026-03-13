import React, { useEffect, useState } from 'react';
import apiClient from '../services/apiClient';
import { useAuth } from '../hooks/useAuth';

const statusBadge = {
    succeeded: 'bg-emerald-500 text-white',
    failed: 'bg-red-500 text-white',
    running: 'bg-yellow-400 text-slate-900',
};

export default function SyncStatus() {
    const { isAdmin } = useAuth();
    const [status, setStatus] = useState([]);
    const [history, setHistory] = useState([]);
    const [loading, setLoading] = useState(true);
    const [error, setError] = useState('');
    const [running, setRunning] = useState(false);

    const fetchSync = async () => {
        setLoading(true);
        setError('');
        try {
            const [statusRes, historyRes] = await Promise.all([
                apiClient.get('/sync/status'),
                apiClient.get('/sync/history'),
            ]);
            setStatus(statusRes.data ?? []);
            setHistory(historyRes.data ?? []);
        } catch (err) {
            setError('Unable to load sync status.');
        } finally {
            setLoading(false);
        }
    };

    useEffect(() => {
        fetchSync();
    }, []);

    const runSync = async () => {
        setRunning(true);
        setError('');
        try {
            await apiClient.post('/sync/run');
            await fetchSync();
        } catch (err) {
            setError('Unable to start sync.');
        } finally {
            setRunning(false);
        }
    };

    return (
        <div className="space-y-6">
            <div className="flex items-center justify-between">
                <div>
                    <h1 className="text-2xl font-semibold text-slate-900">Sync Status</h1>
                    <p className="text-slate-600">Monitor data sync health.</p>
                </div>
                {isAdmin && (
                    <button
                        onClick={runSync}
                        className="rounded-lg bg-[#4972FF] px-4 py-2 text-sm font-semibold text-white"
                        disabled={running}
                    >
                        {running ? 'Syncing...' : 'Sync Now'}
                    </button>
                )}
            </div>

            {error && <div className="rounded-xl bg-red-50 px-4 py-3 text-sm text-red-600">{error}</div>}

            <div className="grid gap-4 md:grid-cols-2 xl:grid-cols-3">
                {loading ? (
                    <div className="rounded-2xl bg-white p-4 shadow-sm">Loading...</div>
                ) : (
                    status.map((service) => (
                        <div key={service.id} className="rounded-2xl border border-slate-100 bg-white p-4 shadow-sm">
                            <div className="flex items-center justify-between">
                                <p className="text-sm font-semibold text-slate-900">{service.service_name}</p>
                                <span className={`rounded-full px-2 py-1 text-xs font-semibold ${statusBadge[service.status] ?? 'bg-slate-200 text-slate-700'}`}>
                                    {service.status}
                                </span>
                            </div>
                            <p className="mt-2 text-xs text-slate-500">Last sync: {service.started_at?.slice(0, 19) ?? '—'}</p>
                            <p className="mt-1 text-sm text-slate-600">Records: {service.records_processed ?? 0}</p>
                            {service.status === 'failed' && (
                                <p className="mt-2 text-xs text-red-600">{service.error_message}</p>
                            )}
                        </div>
                    ))
                )}
            </div>

            <div className="rounded-2xl border border-slate-100 bg-white p-4 shadow-sm">
                <h2 className="text-lg font-semibold text-slate-900">Sync History</h2>
                <div className="mt-4 overflow-auto">
                    <table className="min-w-full text-sm">
                        <thead className="text-xs uppercase text-slate-500">
                            <tr>
                                <th className="px-3 py-2 text-left">Service</th>
                                <th className="px-3 py-2 text-left">Started</th>
                                <th className="px-3 py-2 text-left">Duration</th>
                                <th className="px-3 py-2 text-left">Status</th>
                                <th className="px-3 py-2 text-left">Records</th>
                            </tr>
                        </thead>
                        <tbody className="divide-y divide-slate-100">
                            {history.map((entry) => (
                                <tr key={entry.id}>
                                    <td className="px-3 py-2 text-slate-700">{entry.service_name}</td>
                                    <td className="px-3 py-2 text-slate-500">{entry.started_at?.slice(0, 19) ?? '—'}</td>
                                    <td className="px-3 py-2 text-slate-500">
                                        {entry.completed_at && entry.started_at
                                            ? `${Math.round((new Date(entry.completed_at) - new Date(entry.started_at)) / 1000)}s`
                                            : '—'}
                                    </td>
                                    <td className="px-3 py-2">
                                        <span className={`rounded-full px-2 py-1 text-xs font-semibold ${statusBadge[entry.status] ?? 'bg-slate-200 text-slate-700'}`}>
                                            {entry.status}
                                        </span>
                                    </td>
                                    <td className="px-3 py-2 text-slate-500">{entry.records_processed ?? 0}</td>
                                </tr>
                            ))}
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    );
}
