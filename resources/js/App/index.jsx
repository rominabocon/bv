import React from 'react';
import { BrowserRouter, Routes, Route, Navigate } from 'react-router-dom';
import PrivateRoute from '../components/PrivateRoute';
import Login from '../pages/Login';
import Dashboard from '../pages/Dashboard';
import ClientList from '../pages/ClientList';
import ClientDetail from '../pages/ClientDetail';
import TeamList from '../pages/TeamList';
import TeamMemberDetail from '../pages/TeamMemberDetail';
import AlertsCenter from '../pages/AlertsCenter';
import BusinessHealth from '../pages/BusinessHealth';
import Reports from '../pages/Reports';
import Settings from '../pages/Settings';
import SyncStatus from '../pages/SyncStatus';

export default function App() {
    return (
        <BrowserRouter>
            <Routes>
                <Route path="/login" element={<Login />} />
                <Route element={<PrivateRoute />}>
                    <Route path="/" element={<Dashboard />} />
                    <Route path="/clients" element={<ClientList />} />
                    <Route path="/clients/:id" element={<ClientDetail />} />
                    <Route path="/team" element={<TeamList />} />
                    <Route path="/team/:id" element={<TeamMemberDetail />} />
                    <Route path="/alerts" element={<AlertsCenter />} />
                    <Route path="/business-health" element={<BusinessHealth />} />
                    <Route path="/reports" element={<Reports />} />
                    <Route path="/settings" element={<Settings />} />
                    <Route path="/sync" element={<SyncStatus />} />
                    <Route path="*" element={<Navigate to="/" replace />} />
                </Route>
            </Routes>
        </BrowserRouter>
    );
}
