import React, { useEffect, useMemo, useState } from 'react';
import { useNavigate } from 'react-router-dom';
import apiClient from '../services/apiClient';

const sopBadge = (score) => {
    if (score >= 80) return 'bg-emerald-500 text-white';
    if (score >= 60) return 'bg-yellow-400 text-slate-900';
    return 'bg-red-500 text-white';
};

export default function TeamList() {
    const navigate = useNavigate();
    const [members, setMembers] = useState([]);
    const [loading, setLoading] = useState(true);
    const [error, setError] = useState('');

    useEffect(() => {
        const fetchMembers = async () => {
            setLoading(true);
            setError('');
            try {
                const response = await apiClient.get('/team-members');
                const rows = response.data ?? [];

                const withLastEntry = await Promise.all(
                    rows.map(async (member) => {
                        try {
                            const detail = await apiClient.get(`/team-members/${member.id}`);
                            const latestEntry = detail.data?.time_entries?.[0];
                            return {
                                ...member,
                                last_time_entry: latestEntry?.logged_at ?? null,
                            };
                        } catch (err) {
                            return { ...member, last_time_entry: null };
                        }
                    })
                );

                setMembers(withLastEntry);
            } catch (err) {
                setError('Unable to load team members.');
            } finally {
                setLoading(false);
            }
        };

        fetchMembers();
    }, []);

    const rows = useMemo(() => members, [members]);

    return (
        <div className="space-y-6">
            <div>
                <h1 className="text-2xl font-semibold text-slate-900">Team Members</h1>
                <p className="text-slate-600">Monitor SOP compliance and team activity.</p>
            </div>

            {error && <div className="rounded-xl bg-red-50 px-4 py-3 text-sm text-red-600">{error}</div>}

            <div className="overflow-hidden rounded-2xl border border-slate-100 bg-white shadow-sm">
                <table className="min-w-full text-sm">
                    <thead className="bg-slate-50 text-xs uppercase text-slate-500">
                        <tr>
                            <th className="px-4 py-3 text-left">Name</th>
                            <th className="px-4 py-3 text-left">Role</th>
                            <th className="px-4 py-3 text-left">SOP Compliance</th>
                            <th className="px-4 py-3 text-left">Tasks Completed</th>
                            <th className="px-4 py-3 text-left">Hours Logged</th>
                            <th className="px-4 py-3 text-left">Last Entry</th>
                        </tr>
                    </thead>
                    <tbody className="divide-y divide-slate-100">
                        {loading ? (
                            <tr>
                                <td className="px-4 py-6 text-center text-slate-500" colSpan={6}>
                                    Loading team members...
                                </td>
                            </tr>
                        ) : rows.length === 0 ? (
                            <tr>
                                <td className="px-4 py-6 text-center text-slate-500" colSpan={6}>
                                    No team members found.
                                </td>
                            </tr>
                        ) : (
                            rows.map((member) => (
                                <tr
                                    key={member.id}
                                    className="cursor-pointer hover:bg-slate-50"
                                    onClick={() => navigate(`/team/${member.id}`)}
                                >
                                    <td className="px-4 py-4 font-medium text-slate-900">{member.name}</td>
                                    <td className="px-4 py-4 text-slate-600">{member.role}</td>
                                    <td className="px-4 py-4">
                                        <span className={`rounded-full px-2 py-1 text-xs font-semibold ${sopBadge(member.sop_score ?? 0)}`}>
                                            {Number(member.sop_score ?? 0).toFixed(1)}%
                                        </span>
                                    </td>
                                    <td className="px-4 py-4 text-slate-700">{member.tasks_completed ?? 0}</td>
                                    <td className="px-4 py-4 text-slate-700">{member.hours_logged ?? 0}</td>
                                    <td className="px-4 py-4 text-slate-500">
                                        {member.last_time_entry ? new Date(member.last_time_entry).toLocaleDateString() : '—'}
                                    </td>
                                </tr>
                            ))
                        )}
                    </tbody>
                </table>
            </div>
        </div>
    );
}
