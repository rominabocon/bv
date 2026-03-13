import React, { useEffect, useMemo, useState } from 'react';
import apiClient from '../services/apiClient';

const sectionOptions = [
    { key: 'executive_summary', label: 'Executive Summary' },
    { key: 'work_completed', label: 'Work Completed' },
    { key: 'consulting_provided', label: 'Consulting' },
    { key: 'tools_provided', label: 'Tools' },
    { key: 'kpi_summary', label: 'KPI Summary' },
    { key: 'financial_summary', label: 'Financial Summary' },
    { key: 'upcoming_priorities', label: 'Upcoming Priorities' },
];

export default function Reports() {
    const [clients, setClients] = useState([]);
    const [clientId, setClientId] = useState('');
    const [fromDate, setFromDate] = useState('');
    const [toDate, setToDate] = useState('');
    const [sections, setSections] = useState(
        sectionOptions.reduce((acc, option) => ({ ...acc, [option.key]: true }), {})
    );
    const [preview, setPreview] = useState(null);
    const [loading, setLoading] = useState(false);
    const [error, setError] = useState('');

    useEffect(() => {
        const now = new Date();
        const firstDay = new Date(now.getFullYear(), now.getMonth(), 1);
        const lastDay = new Date(now.getFullYear(), now.getMonth() + 1, 0);
        setFromDate(firstDay.toISOString().slice(0, 10));
        setToDate(lastDay.toISOString().slice(0, 10));

        const fetchClients = async () => {
            try {
                const response = await apiClient.get('/clients');
                const rows = response.data ?? [];
                setClients(rows);
                if (rows.length) {
                    setClientId(rows[0].id);
                }
            } catch (err) {
                setError('Unable to load clients.');
            }
        };

        fetchClients();
    }, []);

    const selectedSections = useMemo(
        () => sectionOptions.filter((option) => sections[option.key]).map((option) => option.key),
        [sections]
    );

    const handleToggle = (key) => {
        setSections((prev) => ({ ...prev, [key]: !prev[key] }));
    };

    const generatePreview = async () => {
        if (!clientId) {
            setError('Select a client to generate a report.');
            return;
        }
        setLoading(true);
        setError('');
        try {
            const response = await apiClient.post(
                '/reports/generate',
                {
                    client_id: clientId,
                    start_date: fromDate,
                    end_date: toDate,
                    sections: selectedSections,
                    format: 'json',
                },
                {
                    headers: {
                        Accept: 'application/json',
                    },
                }
            );
            setPreview(response.data ?? null);
        } catch (err) {
            setError('Unable to generate report preview.');
        } finally {
            setLoading(false);
        }
    };

    const downloadDocx = async () => {
        if (!clientId) {
            setError('Select a client to generate a report.');
            return;
        }

        setLoading(true);
        setError('');
        try {
            const response = await apiClient.post(
                '/reports/generate',
                {
                    client_id: clientId,
                    start_date: fromDate,
                    end_date: toDate,
                    sections: selectedSections,
                },
                { responseType: 'blob' }
            );

            const url = window.URL.createObjectURL(response.data);
            const link = document.createElement('a');
            link.href = url;
            link.download = `client-report-${clientId}.docx`;
            document.body.appendChild(link);
            link.click();
            link.remove();
        } catch (err) {
            setError('Unable to download report.');
        } finally {
            setLoading(false);
        }
    };

    return (
        <div className="space-y-6">
            <div>
                <h1 className="text-2xl font-semibold text-slate-900">Reports</h1>
                <p className="text-slate-600">Generate client-facing executive reports.</p>
            </div>

            {error && <div className="rounded-xl bg-red-50 px-4 py-3 text-sm text-red-600">{error}</div>}

            <div className="grid gap-6 lg:grid-cols-[1fr,2fr]">
                <div className="rounded-2xl border border-slate-100 bg-white p-5 shadow-sm">
                    <h2 className="text-lg font-semibold text-slate-900">Report Inputs</h2>
                    <div className="mt-4 space-y-4">
                        <div>
                            <label className="text-sm text-slate-600">Client</label>
                            <select
                                value={clientId}
                                onChange={(event) => setClientId(event.target.value)}
                                className="mt-2 w-full rounded-lg border border-slate-200 px-3 py-2 text-sm"
                            >
                                {clients.map((client) => (
                                    <option key={client.id} value={client.id}>
                                        {client.name}
                                    </option>
                                ))}
                            </select>
                        </div>
                        <div className="grid grid-cols-2 gap-3">
                            <div>
                                <label className="text-sm text-slate-600">From</label>
                                <input
                                    type="date"
                                    value={fromDate}
                                    onChange={(event) => setFromDate(event.target.value)}
                                    className="mt-2 w-full rounded-lg border border-slate-200 px-3 py-2 text-sm"
                                />
                            </div>
                            <div>
                                <label className="text-sm text-slate-600">To</label>
                                <input
                                    type="date"
                                    value={toDate}
                                    onChange={(event) => setToDate(event.target.value)}
                                    className="mt-2 w-full rounded-lg border border-slate-200 px-3 py-2 text-sm"
                                />
                            </div>
                        </div>
                        <div>
                            <p className="text-sm text-slate-600">Sections</p>
                            <div className="mt-2 space-y-2">
                                {sectionOptions.map((option) => (
                                    <label key={option.key} className="flex items-center gap-2 text-sm text-slate-600">
                                        <input
                                            type="checkbox"
                                            checked={sections[option.key]}
                                            onChange={() => handleToggle(option.key)}
                                        />
                                        {option.label}
                                    </label>
                                ))}
                            </div>
                        </div>
                        <button
                            onClick={generatePreview}
                            className="w-full rounded-lg bg-[#4972FF] px-4 py-2 text-sm font-semibold text-white"
                            disabled={loading}
                        >
                            {loading ? 'Generating...' : 'Generate Report'}
                        </button>
                        <button
                            onClick={downloadDocx}
                            className="w-full rounded-lg border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-600"
                            disabled={loading}
                        >
                            Download as Word
                        </button>
                    </div>
                </div>

                <div className="rounded-2xl border border-slate-100 bg-white p-5 shadow-sm">
                    <div className="flex items-center justify-between">
                        <h2 className="text-lg font-semibold text-slate-900">Preview</h2>
                        {loading && <span className="text-xs text-slate-500">Generating...</span>}
                    </div>
                    <div className="mt-4 space-y-4 text-sm text-slate-700">
                        {loading ? (
                            <div className="rounded-xl bg-slate-100 px-4 py-6 text-center text-slate-500">
                                Generating report...
                            </div>
                        ) : preview ? (
                            sectionOptions.map((option) => (
                                sections[option.key] && (
                                    <div key={option.key}>
                                        <h3 className="text-sm font-semibold text-slate-900">{option.label}</h3>
                                        <p className="mt-1 text-slate-600">
                                            {preview[option.key] ?? 'No data available.'}
                                        </p>
                                    </div>
                                )
                            ))
                        ) : (
                            <div className="rounded-xl bg-slate-100 px-4 py-6 text-center text-slate-500">
                                Generate a report to see the preview.
                            </div>
                        )}
                    </div>
                </div>
            </div>
        </div>
    );
}
