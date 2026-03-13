import React, { useEffect, useMemo, useState } from 'react';
import { useParams } from 'react-router-dom';
import apiClient from '../services/apiClient';

const sopBadge = (score) => {
    if (score >= 80) return 'bg-emerald-500 text-white';
    if (score >= 60) return 'bg-yellow-400 text-slate-900';
    return 'bg-red-500 text-white';
};

const statusColumns = [
    { key: 'in_progress', label: 'In Progress' },
    { key: 'qa', label: 'In QA' },
    { key: 'done', label: 'Completed This Month' },
];

export default function TeamMemberDetail() {
    const { id } = useParams();
    const [loading, setLoading] = useState(true);
    const [error, setError] = useState('');
    const [data, setData] = useState(null);

    useEffect(() => {
        const fetchMember = async () => {
            setLoading(true);
            setError('');
            try {
                const response = await apiClient.get(`/team-members/${id}`);
                setData(response.data);
            } catch (err) {
                setError('Unable to load team member details.');
            } finally {
                setLoading(false);
            }
        };

        fetchMember();
    }, [id]);

    const member = data?.member;
    const violations = data?.sop_violations ?? [];
    const timeEntries = data?.time_entries ?? [];
    const taskHistory = data?.task_history ?? [];
    const heatmap = data?.activity_heatmap ?? [];

    const sopScore = useMemo(() => {
        if (!timeEntries.length) return 0;
        const compliant = timeEntries.filter((entry) => entry.sop_compliant).length;
        return (compliant / timeEntries.length) * 100;
    }, [timeEntries]);

    const stats = useMemo(() => {
        const totalMinutes = timeEntries.reduce((sum, entry) => sum + (entry.duration_minutes ?? 0), 0);
        const totalHours = totalMinutes / 60;
        const avgDaily = heatmap.length ? totalHours / heatmap.length : 0;
        const tasksCompleted = taskHistory.filter((task) => task.status === 'done').length;
        const overdueTasks = taskHistory.filter(
            (task) => task.status !== 'done' && task.due_date && new Date(task.due_date) < new Date()
        ).length;

        return {
            totalHours,
            avgDaily,
            tasksCompleted,
            overdueTasks,
        };
    }, [timeEntries, heatmap, taskHistory]);

    const heatmapDays = useMemo(() => {
        const map = heatmap.reduce((acc, item) => {
            acc[item.day] = item.hours;
            return acc;
        }, {});

        const days = [];
        const today = new Date();
        for (let i = 29; i >= 0; i -= 1) {
            const date = new Date(today);
            date.setDate(today.getDate() - i);
            const key = date.toISOString().slice(0, 10);
            const hours = map[key] ?? 0;
            days.push({
                day: key,
                hours,
                intensity: hours === 0 ? 0 : Math.min(hours / 4, 1),
            });
        }

        return days;
    }, [heatmap]);

    const tasksByStatus = useMemo(() => {
        const byStatus = {
            in_progress: [],
            qa: [],
            done: [],
        };

        taskHistory.forEach((task) => {
            if (task.status === 'done') {
                byStatus.done.push(task);
            } else if (task.status === 'qa') {
                byStatus.qa.push(task);
            } else {
                byStatus.in_progress.push(task);
            }
        });

        return byStatus;
    }, [taskHistory]);

    if (loading) {
        return <div className="text-sm text-slate-500">Loading team member...</div>;
    }

    if (error) {
        return <div className="rounded-xl bg-red-50 px-4 py-3 text-sm text-red-600">{error}</div>;
    }

    if (!member) {
        return <div className="text-sm text-slate-500">Team member not found.</div>;
    }

    return (
        <div className="space-y-8">
            <div className="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
                <div>
                    <h1 className="text-2xl font-semibold text-slate-900">{member.name}</h1>
                    <p className="text-slate-600">{member.role}</p>
                </div>
                <span className={`rounded-full px-3 py-1 text-xs font-semibold ${sopBadge(sopScore)}`}>
                    SOP {Number(sopScore).toFixed(1)}%
                </span>
            </div>

            <div className="grid gap-4 md:grid-cols-2 xl:grid-cols-4">
                {[
                    { label: 'Total hours (month)', value: Number(stats.totalHours).toFixed(1) },
                    { label: 'Avg hours/day', value: Number(stats.avgDaily).toFixed(1) },
                    { label: 'Tasks completed', value: stats.tasksCompleted },
                    { label: 'Overdue tasks', value: stats.overdueTasks },
                ].map((card) => (
                    <div key={card.label} className="rounded-2xl border border-slate-100 bg-white p-4 shadow-sm">
                        <p className="text-xs uppercase text-slate-500">{card.label}</p>
                        <p className="mt-2 text-xl font-semibold text-slate-900">{card.value}</p>
                    </div>
                ))}
            </div>

            <div className="rounded-2xl border border-slate-100 bg-white p-4 shadow-sm">
                <h2 className="text-lg font-semibold text-slate-900">Activity heatmap (30 days)</h2>
                <div className="mt-4 grid grid-cols-10 gap-2">
                    {heatmapDays.map((day) => (
                        <div
                            key={day.day}
                            title={`${day.day}: ${day.hours}h`}
                            className="h-6 w-full rounded"
                            style={{
                                backgroundColor: day.hours === 0 ? '#FCA5A5' : `rgba(73, 114, 255, ${0.2 + day.intensity * 0.8})`,
                            }}
                        />
                    ))}
                </div>
            </div>

            <div className="rounded-2xl border border-slate-100 bg-white p-4 shadow-sm">
                <h2 className="text-lg font-semibold text-slate-900">SOP Violations</h2>
                <div className="mt-4 overflow-auto">
                    <table className="min-w-full text-sm">
                        <thead className="text-xs uppercase text-slate-500">
                            <tr>
                                <th className="px-3 py-2 text-left">Original Title</th>
                                <th className="px-3 py-2 text-left">Violations</th>
                                <th className="px-3 py-2 text-left">Claude Suggestion</th>
                            </tr>
                        </thead>
                        <tbody className="divide-y divide-slate-100">
                            {violations.map((entry) => (
                                <tr key={entry.id}>
                                    <td className="px-3 py-2 text-slate-700">{entry.title}</td>
                                    <td className="px-3 py-2">
                                        <div className="flex flex-wrap gap-2">
                                            {(entry.violation_types ?? []).map((violation) => (
                                                <span
                                                    key={violation}
                                                    className="rounded-full bg-red-100 px-2 py-1 text-xs font-semibold text-red-700"
                                                >
                                                    {violation}
                                                </span>
                                            ))}
                                        </div>
                                    </td>
                                    <td className="px-3 py-2 text-emerald-600">
                                        {entry.description ?? 'Suggested correction pending'}
                                    </td>
                                </tr>
                            ))}
                        </tbody>
                    </table>
                </div>
            </div>

            <div className="grid gap-6 lg:grid-cols-3">
                {statusColumns.map((column) => (
                    <div key={column.key} className="rounded-2xl border border-slate-100 bg-white p-4 shadow-sm">
                        <h3 className="text-base font-semibold text-slate-900">{column.label}</h3>
                        <div className="mt-4 space-y-3">
                            {tasksByStatus[column.key].length === 0 ? (
                                <p className="text-sm text-slate-500">No tasks.</p>
                            ) : (
                                tasksByStatus[column.key].map((task) => (
                                    <div key={task.id} className="rounded-xl border border-slate-100 p-3">
                                        <p className="text-sm font-semibold text-slate-900">{task.title}</p>
                                        <p className="mt-1 text-xs text-slate-500">Due {task.due_date ?? '—'}</p>
                                    </div>
                                ))
                            )}
                        </div>
                    </div>
                ))}
            </div>
        </div>
    );
}
