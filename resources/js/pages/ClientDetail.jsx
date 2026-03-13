import React, { useEffect, useMemo, useState } from 'react';
import { useParams } from 'react-router-dom';
import {
    Line,
    LineChart,
    Pie,
    PieChart,
    ResponsiveContainer,
    Tooltip,
    XAxis,
    YAxis,
    Cell,
} from 'recharts';
import apiClient from '../services/apiClient';

const healthBadge = {
    healthy: 'bg-emerald-500 text-white',
    monitor: 'bg-yellow-400 text-slate-900',
    at_risk: 'bg-red-500 text-white',
};

const statusBadge = {
    open: 'bg-slate-200 text-slate-700',
    in_progress: 'bg-blue-200 text-blue-800',
    qa: 'bg-yellow-200 text-yellow-800',
    done: 'bg-emerald-200 text-emerald-800',
    on_hold: 'bg-slate-200 text-slate-700',
};

const sentimentBadge = {
    positive: 'bg-emerald-200 text-emerald-800',
    neutral: 'bg-slate-200 text-slate-700',
    negative: 'bg-red-200 text-red-800',
    at_risk: 'bg-red-300 text-red-900',
};

export default function ClientDetail() {
    const { id } = useParams();
    const [loading, setLoading] = useState(true);
    const [error, setError] = useState('');
    const [payload, setPayload] = useState(null);

    useEffect(() => {
        const fetchDetail = async () => {
            setLoading(true);
            setError('');
            try {
                const response = await apiClient.get(`/clients/${id}`);
                setPayload(response.data);
            } catch (err) {
                setError('Unable to load client details.');
            } finally {
                setLoading(false);
            }
        };

        fetchDetail();
    }, [id]);

    const client = payload?.client;
    const kpis = payload?.kpis ?? {};
    const healthHistory = payload?.health_score_history ?? [];
    const emails = payload?.recent_emails ?? [];
    const tasks = payload?.recent_tasks ?? [];
    const timeEntries = payload?.recent_time_entries ?? [];

    const getLatestKpiValue = (type) => {
        const entries = kpis[type];
        if (!entries || entries.length === 0) return null;
        return entries[0].value ?? null;
    };

    const hoursThisMonth = getLatestKpiValue('time_hours_client') ?? 0;
    const responseAvg = getLatestKpiValue('email_avg_response_time');
    const taskCompletion = getLatestKpiValue('tasks_completion_rate');

    const sopCompliance = useMemo(() => {
        if (!timeEntries.length) return null;
        const compliant = timeEntries.filter((entry) => entry.sop_compliant).length;
        return (compliant / timeEntries.length) * 100;
    }, [timeEntries]);

    const trendData = useMemo(() => {
        return healthHistory
            .map((score) => ({
                date: score.calculated_at?.slice(0, 10),
                score: score.overall_score,
            }))
            .sort((a, b) => new Date(a.date) - new Date(b.date));
    }, [healthHistory]);

    const hoursByCategory = useMemo(() => {
        const totals = timeEntries.reduce((acc, entry) => {
            const key = entry.code_prefix ?? 'Uncoded';
            acc[key] = (acc[key] ?? 0) + (entry.duration_minutes ?? 0);
            return acc;
        }, {});

        return Object.entries(totals).map(([name, minutes]) => ({
            name,
            value: Math.round((minutes / 60) * 10) / 10,
        }));
    }, [timeEntries]);

    if (loading) {
        return <div className="text-sm text-slate-500">Loading client details...</div>;
    }

    if (error) {
        return <div className="rounded-xl bg-red-50 px-4 py-3 text-sm text-red-600">{error}</div>;
    }

    if (!client) {
        return <div className="text-sm text-slate-500">Client not found.</div>;
    }

    const label = client.latest_health_score?.health_label ?? 'monitor';

    return (
        <div className="space-y-8">
            <div className="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
                <div>
                    <h1 className="text-2xl font-semibold text-slate-900">{client.name}</h1>
                    <p className="text-slate-600">Client performance overview</p>
                </div>
                <div className="flex items-center gap-3">
                    <span className={`rounded-full px-3 py-1 text-xs font-semibold ${healthBadge[label] ?? 'bg-slate-200 text-slate-700'}`}>
                        {label.replace('_', ' ')}
                    </span>
                    <button className="rounded-lg bg-[#4972FF] px-4 py-2 text-sm font-semibold text-white">
                        Generate Report
                    </button>
                </div>
            </div>

            <div className="grid gap-4 md:grid-cols-2 xl:grid-cols-4">
                {[
                    { label: 'Hours this month', value: `${hoursThisMonth} hrs` },
                    { label: 'Avg response time', value: responseAvg ? `${responseAvg} mins` : '—' },
                    { label: 'Task completion rate', value: taskCompletion ? `${(Number(taskCompletion) * 100).toFixed(1)}%` : '—' },
                    { label: 'SOP compliance', value: sopCompliance ? `${Number(sopCompliance).toFixed(1)}%` : '—' },
                ].map((card) => (
                    <div key={card.label} className="rounded-2xl border border-slate-100 bg-white p-4 shadow-sm">
                        <p className="text-xs uppercase text-slate-500">{card.label}</p>
                        <p className="mt-2 text-xl font-semibold text-slate-900">{card.value}</p>
                    </div>
                ))}
            </div>

            <div className="grid gap-6 lg:grid-cols-[2fr,1fr]">
                <div className="rounded-2xl border border-slate-100 bg-white p-4 shadow-sm">
                    <h2 className="text-lg font-semibold text-slate-900">Health score trend (90 days)</h2>
                    <div className="mt-4 h-64">
                        {trendData.length ? (
                            <ResponsiveContainer width="100%" height="100%">
                                <LineChart data={trendData}>
                                    <XAxis dataKey="date" hide />
                                    <YAxis domain={[0, 100]} hide />
                                    <Tooltip />
                                    <Line type="monotone" dataKey="score" stroke="#4972FF" strokeWidth={3} dot={false} />
                                </LineChart>
                            </ResponsiveContainer>
                        ) : (
                            <p className="text-sm text-slate-500">No health score history available.</p>
                        )}
                    </div>
                </div>
                <div className="rounded-2xl border border-slate-100 bg-white p-4 shadow-sm">
                    <h2 className="text-lg font-semibold text-slate-900">Hours by category</h2>
                    <div className="mt-4 h-64">
                        {hoursByCategory.length ? (
                            <ResponsiveContainer width="100%" height="100%">
                                <PieChart>
                                    <Pie data={hoursByCategory} dataKey="value" nameKey="name" innerRadius={50} outerRadius={90}>
                                        {hoursByCategory.map((entry, index) => (
                                            <Cell key={entry.name} fill={['#4972FF', '#3E81FF', '#33CCFF', '#1AB3FF', '#0063AF'][index % 5]} />
                                        ))}
                                    </Pie>
                                    <Tooltip />
                                </PieChart>
                            </ResponsiveContainer>
                        ) : (
                            <p className="text-sm text-slate-500">No time entries yet.</p>
                        )}
                    </div>
                </div>
            </div>

            <div className="grid gap-6 lg:grid-cols-3">
                <div className="rounded-2xl border border-slate-100 bg-white p-4 shadow-sm lg:col-span-2">
                    <h2 className="text-lg font-semibold text-slate-900">Recent Emails</h2>
                    <div className="mt-4 overflow-auto">
                        <table className="min-w-full text-sm">
                            <thead className="text-xs uppercase text-slate-400">
                                <tr>
                                    <th className="px-3 py-2 text-left">Subject</th>
                                    <th className="px-3 py-2 text-left">Sent</th>
                                    <th className="px-3 py-2 text-left">Sentiment</th>
                                </tr>
                            </thead>
                            <tbody className="divide-y divide-slate-100">
                                {emails.map((email) => (
                                    <tr key={email.id}>
                                        <td className="px-3 py-2 text-slate-700">{email.subject}</td>
                                        <td className="px-3 py-2 text-slate-500">
                                            {email.sent_at ? new Date(email.sent_at).toLocaleDateString() : '—'}
                                        </td>
                                        <td className="px-3 py-2">
                                            <span className={`rounded-full px-2 py-1 text-xs font-semibold ${sentimentBadge[email.sentiment_label] ?? 'bg-slate-200 text-slate-700'}`}>
                                                {email.sentiment_label ?? 'unknown'}
                                            </span>
                                        </td>
                                    </tr>
                                ))}
                            </tbody>
                        </table>
                    </div>
                </div>
                <div className="rounded-2xl border border-slate-100 bg-white p-4 shadow-sm">
                    <h2 className="text-lg font-semibold text-slate-900">Recent Tasks</h2>
                    <div className="mt-4 space-y-3">
                        {tasks.map((task) => (
                            <div key={task.id} className="rounded-xl border border-slate-100 p-3">
                                <p className="text-sm font-semibold text-slate-900">{task.title}</p>
                                <div className="mt-2 flex items-center gap-2 text-xs text-slate-500">
                                    <span className={`rounded-full px-2 py-1 font-semibold ${statusBadge[task.status] ?? 'bg-slate-200 text-slate-700'}`}>
                                        {task.status}
                                    </span>
                                    <span>Due {task.due_date ?? '—'}</span>
                                </div>
                            </div>
                        ))}
                    </div>
                </div>
            </div>

            <div className="rounded-2xl border border-slate-100 bg-white p-4 shadow-sm">
                <h2 className="text-lg font-semibold text-slate-900">Recent Time Entries</h2>
                <div className="mt-4 overflow-auto">
                    <table className="min-w-full text-sm">
                        <thead className="text-xs uppercase text-slate-400">
                            <tr>
                                <th className="px-3 py-2 text-left">Title</th>
                                <th className="px-3 py-2 text-left">Logged</th>
                                <th className="px-3 py-2 text-left">Duration</th>
                                <th className="px-3 py-2 text-left">SOP</th>
                            </tr>
                        </thead>
                        <tbody className="divide-y divide-slate-100">
                            {timeEntries.map((entry) => (
                                <tr key={entry.id}>
                                    <td className="px-3 py-2 text-slate-700">{entry.title}</td>
                                    <td className="px-3 py-2 text-slate-500">
                                        {entry.logged_at ? new Date(entry.logged_at).toLocaleDateString() : '—'}
                                    </td>
                                    <td className="px-3 py-2 text-slate-500">{entry.duration_minutes ?? 0} mins</td>
                                    <td className="px-3 py-2">
                                        <span
                                            className={`rounded-full px-2 py-1 text-xs font-semibold ${
                                                entry.sop_compliant ? 'bg-emerald-200 text-emerald-800' : 'bg-red-200 text-red-800'
                                            }`}
                                        >
                                            {entry.sop_compliant ? 'Compliant' : 'Violation'}
                                        </span>
                                    </td>
                                </tr>
                            ))}
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    );
}
