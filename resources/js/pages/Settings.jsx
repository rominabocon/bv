import React, { useEffect, useMemo, useState } from 'react';
import apiClient from '../services/apiClient';
import { useAuth } from '../hooks/useAuth';

const tabs = ['clients', 'team', 'connections', 'alerts'];

const defaultThresholds = {
    email_unanswered_high_hours: '24',
    email_unanswered_critical_hours: '48',
    client_silent_days: '14',
    health_score_at_risk: '60',
    health_score_high_value_threshold: '70',
    sop_compliance_warning: '80',
    qa_bottleneck_hours: '48',
    contract_renewal_warning_days: '30',
    contract_renewal_early_days: '60',
    profit_margin_warning: '40',
};

export default function Settings() {
    const { isAdmin } = useAuth();
    const [activeTab, setActiveTab] = useState('clients');
    const [clients, setClients] = useState([]);
    const [teamMembers, setTeamMembers] = useState([]);
    const [editingClientId, setEditingClientId] = useState(null);
    const [editingTeamId, setEditingTeamId] = useState(null);
    const [clientForm, setClientForm] = useState({});
    const [teamForm, setTeamForm] = useState({});
    const [connections, setConnections] = useState({
        graph: null,
        freedcamp: null,
        airtable: null,
        claude: null,
    });
    const [thresholds, setThresholds] = useState(defaultThresholds);
    const [loading, setLoading] = useState(true);
    const [error, setError] = useState('');
    const [saving, setSaving] = useState(false);

    useEffect(() => {
        const load = async () => {
            setLoading(true);
            setError('');
            try {
                const [clientsRes, teamRes, thresholdsRes] = await Promise.all([
                    apiClient.get('/clients'),
                    apiClient.get('/team-members'),
                    apiClient.get('/settings/thresholds'),
                ]);

                setClients(clientsRes.data ?? []);
                setTeamMembers(teamRes.data ?? []);
                setThresholds({ ...defaultThresholds, ...(thresholdsRes.data ?? {}) });
            } catch (err) {
                setError('Unable to load settings data.');
            } finally {
                setLoading(false);
            }
        };

        load();
    }, []);

    const beginClientEdit = (client) => {
        setEditingClientId(client.id);
        setClientForm({
            name: client.name ?? '',
            primary_email: client.primary_email ?? '',
            email_domain: client.email_domain ?? '',
            contract_hours: client.contract_hours ?? '',
            monthly_rate: client.monthly_rate ?? '',
            is_active: client.is_active ?? false,
        });
    };

    const beginTeamEdit = (member) => {
        setEditingTeamId(member.id);
        setTeamForm({
            name: member.name ?? '',
            email: member.email ?? '',
            outlook_user_id: member.outlook_user_id ?? '',
            freedcamp_user_id: member.freedcamp_user_id ?? '',
            role: member.role ?? '',
            is_active: member.is_active ?? false,
        });
    };

    const saveClient = async (id) => {
        setSaving(true);
        try {
            const response = await apiClient.put(`/clients/${id}`, clientForm);
            setClients((prev) => prev.map((client) => (client.id === id ? response.data : client)));
            setEditingClientId(null);
        } catch (err) {
            setError('Unable to save client.');
        } finally {
            setSaving(false);
        }
    };

    const saveTeamMember = async (id) => {
        setSaving(true);
        try {
            const response = await apiClient.put(`/team-members/${id}`, teamForm);
            setTeamMembers((prev) => prev.map((member) => (member.id === id ? response.data : member)));
            setEditingTeamId(null);
        } catch (err) {
            setError('Unable to save team member.');
        } finally {
            setSaving(false);
        }
    };

    const testConnection = async (key, endpoint) => {
        setConnections((prev) => ({ ...prev, [key]: 'running' }));
        try {
            const response = await apiClient.get(endpoint);
            setConnections((prev) => ({ ...prev, [key]: response.data?.status ?? 'ok' }));
        } catch (err) {
            setConnections((prev) => ({ ...prev, [key]: 'error' }));
        }
    };

    const saveThresholds = async () => {
        setSaving(true);
        setError('');
        try {
            const response = await apiClient.post('/settings/thresholds', {
                thresholds,
            });
            setThresholds({ ...defaultThresholds, ...(response.data ?? {}) });
        } catch (err) {
            setError('Unable to save thresholds.');
        } finally {
            setSaving(false);
        }
    };

    const tabLabel = useMemo(
        () => ({
            clients: 'Clients',
            team: 'Team Members',
            connections: 'API Connections',
            alerts: 'Alert Thresholds',
        }),
        []
    );

    if (loading) {
        return <div className="text-sm text-slate-500">Loading settings...</div>;
    }

    return (
        <div className="space-y-6">
            <div>
                <h1 className="text-2xl font-semibold text-slate-900">Settings</h1>
                <p className="text-slate-600">Manage operational settings and integrations.</p>
            </div>

            {error && <div className="rounded-xl bg-red-50 px-4 py-3 text-sm text-red-600">{error}</div>}

            <div className="flex flex-wrap gap-3">
                {tabs.map((tab) => (
                    <button
                        key={tab}
                        onClick={() => setActiveTab(tab)}
                        className={`rounded-full px-4 py-2 text-sm font-semibold ${
                            activeTab === tab ? 'bg-[#4972FF] text-white' : 'bg-white text-slate-600'
                        } border border-slate-200`}
                    >
                        {tabLabel[tab]}
                    </button>
                ))}
            </div>

            {activeTab === 'clients' && (
                <div className="rounded-2xl border border-slate-100 bg-white p-4 shadow-sm">
                    <h2 className="text-lg font-semibold text-slate-900">Clients</h2>
                    <div className="mt-4 space-y-4">
                        {clients.map((client) => (
                            <div key={client.id} className="rounded-xl border border-slate-100 p-4">
                                <div className="flex items-center justify-between">
                                    <div>
                                        <p className="text-sm font-semibold text-slate-900">{client.name}</p>
                                        <p className="text-xs text-slate-500">{client.primary_email}</p>
                                    </div>
                                    {isAdmin && (
                                        <button
                                            className="rounded-lg border border-slate-200 px-3 py-1 text-xs font-semibold text-slate-600"
                                            onClick={() => beginClientEdit(client)}
                                        >
                                            Edit
                                        </button>
                                    )}
                                </div>
                                {editingClientId === client.id && (
                                    <div className="mt-4 grid gap-3 md:grid-cols-2">
                                        {[
                                            { key: 'name', label: 'Name' },
                                            { key: 'primary_email', label: 'Primary Email' },
                                            { key: 'email_domain', label: 'Email Domain' },
                                            { key: 'contract_hours', label: 'Contract Hours' },
                                            { key: 'monthly_rate', label: 'Monthly Rate' },
                                        ].map((field) => (
                                            <div key={field.key}>
                                                <label className="text-xs text-slate-500">{field.label}</label>
                                                <input
                                                    value={clientForm[field.key] ?? ''}
                                                    onChange={(event) =>
                                                        setClientForm((prev) => ({ ...prev, [field.key]: event.target.value }))
                                                    }
                                                    className="mt-2 w-full rounded-lg border border-slate-200 px-3 py-2 text-sm"
                                                />
                                            </div>
                                        ))}
                                        <label className="flex items-center gap-2 text-sm text-slate-600">
                                            <input
                                                type="checkbox"
                                                checked={clientForm.is_active ?? false}
                                                onChange={(event) =>
                                                    setClientForm((prev) => ({ ...prev, is_active: event.target.checked }))
                                                }
                                            />
                                            Active
                                        </label>
                                        <div className="flex gap-2 md:col-span-2">
                                            <button
                                                onClick={() => saveClient(client.id)}
                                                className="rounded-lg bg-[#4972FF] px-4 py-2 text-sm font-semibold text-white"
                                                disabled={saving}
                                            >
                                                Save
                                            </button>
                                            <button
                                                onClick={() => setEditingClientId(null)}
                                                className="rounded-lg border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-600"
                                            >
                                                Cancel
                                            </button>
                                        </div>
                                    </div>
                                )}
                            </div>
                        ))}
                    </div>
                </div>
            )}

            {activeTab === 'team' && (
                <div className="rounded-2xl border border-slate-100 bg-white p-4 shadow-sm">
                    <h2 className="text-lg font-semibold text-slate-900">Team Members</h2>
                    <div className="mt-4 space-y-4">
                        {teamMembers.map((member) => (
                            <div key={member.id} className="rounded-xl border border-slate-100 p-4">
                                <div className="flex items-center justify-between">
                                    <div>
                                        <p className="text-sm font-semibold text-slate-900">{member.name}</p>
                                        <p className="text-xs text-slate-500">{member.email}</p>
                                    </div>
                                    {isAdmin && (
                                        <button
                                            className="rounded-lg border border-slate-200 px-3 py-1 text-xs font-semibold text-slate-600"
                                            onClick={() => beginTeamEdit(member)}
                                        >
                                            Edit
                                        </button>
                                    )}
                                </div>
                                {editingTeamId === member.id && (
                                    <div className="mt-4 grid gap-3 md:grid-cols-2">
                                        {[
                                            { key: 'name', label: 'Name' },
                                            { key: 'email', label: 'Email' },
                                            { key: 'outlook_user_id', label: 'Outlook User ID' },
                                            { key: 'freedcamp_user_id', label: 'Freedcamp User ID' },
                                            { key: 'role', label: 'Role' },
                                        ].map((field) => (
                                            <div key={field.key}>
                                                <label className="text-xs text-slate-500">{field.label}</label>
                                                <input
                                                    value={teamForm[field.key] ?? ''}
                                                    onChange={(event) =>
                                                        setTeamForm((prev) => ({ ...prev, [field.key]: event.target.value }))
                                                    }
                                                    className="mt-2 w-full rounded-lg border border-slate-200 px-3 py-2 text-sm"
                                                />
                                            </div>
                                        ))}
                                        <label className="flex items-center gap-2 text-sm text-slate-600">
                                            <input
                                                type="checkbox"
                                                checked={teamForm.is_active ?? false}
                                                onChange={(event) =>
                                                    setTeamForm((prev) => ({ ...prev, is_active: event.target.checked }))
                                                }
                                            />
                                            Active
                                        </label>
                                        <div className="flex gap-2 md:col-span-2">
                                            <button
                                                onClick={() => saveTeamMember(member.id)}
                                                className="rounded-lg bg-[#4972FF] px-4 py-2 text-sm font-semibold text-white"
                                                disabled={saving}
                                            >
                                                Save
                                            </button>
                                            <button
                                                onClick={() => setEditingTeamId(null)}
                                                className="rounded-lg border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-600"
                                            >
                                                Cancel
                                            </button>
                                        </div>
                                    </div>
                                )}
                            </div>
                        ))}
                    </div>
                </div>
            )}

            {activeTab === 'connections' && (
                <div className="rounded-2xl border border-slate-100 bg-white p-4 shadow-sm">
                    <h2 className="text-lg font-semibold text-slate-900">API Connections</h2>
                    <div className="mt-4 grid gap-4 md:grid-cols-2">
                        {[
                            { key: 'graph', label: 'Microsoft Graph', endpoint: '/settings/test-graph' },
                            { key: 'freedcamp', label: 'Freedcamp', endpoint: '/settings/test-freedcamp' },
                            { key: 'airtable', label: 'Airtable', endpoint: '/settings/test-airtable' },
                            { key: 'claude', label: 'Claude', endpoint: '/settings/test-claude' },
                        ].map((item) => (
                            <div key={item.key} className="rounded-xl border border-slate-100 p-4">
                                <div className="flex items-center justify-between">
                                    <div>
                                        <p className="text-sm font-semibold text-slate-900">{item.label}</p>
                                        <p className="text-xs text-slate-500">
                                            {connections[item.key] === 'ok'
                                                ? 'Connected'
                                                : connections[item.key] === 'error'
                                                ? 'Error'
                                                : 'Not tested'}
                                        </p>
                                    </div>
                                    <span>
                                        {connections[item.key] === 'ok' ? '✅' : connections[item.key] === 'error' ? '❌' : '—'}
                                    </span>
                                </div>
                                {isAdmin && (
                                    <button
                                        onClick={() => testConnection(item.key, item.endpoint)}
                                        className="mt-3 rounded-lg border border-slate-200 px-3 py-1 text-xs font-semibold text-slate-600"
                                    >
                                        Test Connection
                                    </button>
                                )}
                            </div>
                        ))}
                    </div>
                </div>
            )}

            {activeTab === 'alerts' && (
                <div className="rounded-2xl border border-slate-100 bg-white p-4 shadow-sm">
                    <h2 className="text-lg font-semibold text-slate-900">Alert Thresholds</h2>
                    <div className="mt-4 grid gap-4 md:grid-cols-2">
                        {Object.entries(thresholds).map(([key, value]) => (
                            <div key={key}>
                                <label className="text-xs text-slate-500">{key}</label>
                                <input
                                    value={value}
                                    onChange={(event) =>
                                        setThresholds((prev) => ({ ...prev, [key]: event.target.value }))
                                    }
                                    className="mt-2 w-full rounded-lg border border-slate-200 px-3 py-2 text-sm"
                                />
                            </div>
                        ))}
                    </div>
                    {isAdmin && (
                        <button
                            onClick={saveThresholds}
                            className="mt-4 rounded-lg bg-[#4972FF] px-4 py-2 text-sm font-semibold text-white"
                            disabled={saving}
                        >
                            Save Thresholds
                        </button>
                    )}
                </div>
            )}
        </div>
    );
}
