import React, { useCallback, useEffect, useMemo, useState } from 'react';
import {
    Bar,
    BarChart,
    CartesianGrid,
    ResponsiveContainer,
    Tooltip,
    XAxis,
    YAxis,
} from 'recharts';
import apiClient from '../services/apiClient';

const cardClass = 'rounded-2xl border border-slate-100 bg-white p-4 shadow-sm';

const formatCurrency = (value) =>
    new Intl.NumberFormat('en-US', { style: 'currency', currency: 'USD', maximumFractionDigits: 0 }).format(value ?? 0);

export default function BusinessHealth() {
    const [loading, setLoading] = useState(true);
    const [error, setError] = useState('');

    const [summary, setSummary] = useState(null);
    const [profitability, setProfitability] = useState([]);

    const fetchData = useCallback(async () => {
        setLoading(true);
        setError('');
        try {
            const [summaryRes, profRes] = await Promise.all([
                apiClient.get('/business-health/summary'),
                apiClient.get('/business-health/profitability'),
            ]);

            setSummary(summaryRes.data ?? null);
            setProfitability(profRes.data ?? []);
        } catch (err) {
            setError('Unable to load business health data.');
        } finally {
            setLoading(false);
        }
    }, []);

    useEffect(() => {
        fetchData();
    }, [fetchData]);

    const topProfitable = useMemo(() => {
        return profitability
            .filter((row) => row.effective_hourly_rate !== null)
            .slice(0, 15);
    }, [profitability]);

    const lowProfitable = useMemo(() => {
        return [...profitability]
            .filter((row) => row.effective_hourly_rate !== null)
            .sort((a, b) => (a.effective_hourly_rate ?? 0) - (b.effective_hourly_rate ?? 0))
            .slice(0, 15);
    }, [profitability]);

    if (loading) {
        return <div className="text-sm text-slate-500">Loading business health data...</div>;
    }

    return (
        <div className="space-y-8">
            <div>
                <h1 className="text-2xl font-semibold text-slate-900">Business Health</h1>
                <p className="text-slate-600">Client profitability overview.</p>
            </div>

            {error && <div className="rounded-xl bg-red-50 px-4 py-3 text-sm text-red-600">{error}</div>}

            {/* Summary card */}
            <div className="grid gap-4 md:grid-cols-2">
                <div className={cardClass}>
                    <p className="text-xs uppercase tracking-wide text-slate-500">Active Clients</p>
                    <p className="mt-2 text-xl font-semibold text-slate-900">{summary?.active_clients ?? 0}</p>
                </div>
            </div>

            {/* Profitability */}
            <div className="space-y-8">
                <div className="grid gap-6 lg:grid-cols-2">
                    <div className={cardClass}>
                        <h2 className="text-lg font-semibold text-slate-900">Highest Effective Rate</h2>
                        <p className="text-xs text-slate-500">Clients with best revenue-to-hours ratio</p>
                        <div className="mt-4 h-80">
                            {topProfitable.length ? (
                                <ResponsiveContainer width="100%" height="100%">
                                    <BarChart data={topProfitable} layout="vertical" margin={{ left: 120 }}>
                                        <CartesianGrid strokeDasharray="3 3" stroke="#e2e8f0" />
                                        <XAxis type="number" tickFormatter={(v) => `$${v}`} tick={{ fontSize: 12 }} stroke="#94a3b8" />
                                        <YAxis type="category" dataKey="client.name" tick={{ fontSize: 11 }} stroke="#94a3b8" width={110} />
                                        <Tooltip formatter={(value) => formatCurrency(value)} />
                                        <Bar dataKey="effective_hourly_rate" fill="#10B981" radius={[0, 4, 4, 0]} name="Eff. Rate" />
                                    </BarChart>
                                </ResponsiveContainer>
                            ) : (
                                <p className="text-sm text-slate-500">No profitability data available.</p>
                            )}
                        </div>
                    </div>

                    <div className={cardClass}>
                        <h2 className="text-lg font-semibold text-slate-900">Lowest Effective Rate</h2>
                        <p className="text-xs text-slate-500">Clients that may need rate adjustments</p>
                        <div className="mt-4 h-80">
                            {lowProfitable.length ? (
                                <ResponsiveContainer width="100%" height="100%">
                                    <BarChart data={lowProfitable} layout="vertical" margin={{ left: 120 }}>
                                        <CartesianGrid strokeDasharray="3 3" stroke="#e2e8f0" />
                                        <XAxis type="number" tickFormatter={(v) => `$${v}`} tick={{ fontSize: 12 }} stroke="#94a3b8" />
                                        <YAxis type="category" dataKey="client.name" tick={{ fontSize: 11 }} stroke="#94a3b8" width={110} />
                                        <Tooltip formatter={(value) => formatCurrency(value)} />
                                        <Bar dataKey="effective_hourly_rate" fill="#EF4444" radius={[0, 4, 4, 0]} name="Eff. Rate" />
                                    </BarChart>
                                </ResponsiveContainer>
                            ) : (
                                <p className="text-sm text-slate-500">No profitability data available.</p>
                            )}
                        </div>
                    </div>
                </div>

                <div className={cardClass}>
                    <h2 className="text-lg font-semibold text-slate-900">Client Profitability — Current Month</h2>
                    <div className="mt-4 overflow-auto max-h-[500px]">
                        <table className="min-w-full text-sm">
                            <thead className="text-xs uppercase text-slate-400 sticky top-0 bg-white">
                                <tr>
                                    <th className="px-3 py-2 text-left">Client</th>
                                    <th className="px-3 py-2 text-right">Monthly Rate</th>
                                    <th className="px-3 py-2 text-right">Hours Delivered</th>
                                    <th className="px-3 py-2 text-right">Eff. Hourly Rate</th>
                                </tr>
                            </thead>
                            <tbody className="divide-y divide-slate-100">
                                {profitability.map((row, index) => (
                                    <tr key={index}>
                                        <td className="px-3 py-2 font-medium text-slate-700">{row.client?.name ?? '—'}</td>
                                        <td className="px-3 py-2 text-right text-slate-600">{formatCurrency(row.monthly_rate)}</td>
                                        <td className="px-3 py-2 text-right text-slate-600">{row.hours_delivered ?? 0}</td>
                                        <td className={`px-3 py-2 text-right font-semibold ${
                                            row.effective_hourly_rate === null ? 'text-slate-400'
                                            : row.effective_hourly_rate >= 100 ? 'text-emerald-600'
                                            : row.effective_hourly_rate >= 50 ? 'text-yellow-600'
                                            : 'text-red-600'
                                        }`}>
                                            {row.effective_hourly_rate !== null ? formatCurrency(row.effective_hourly_rate) : '—'}
                                        </td>
                                    </tr>
                                ))}
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    );
}
