import React from 'react';
import { createRoot } from 'react-dom/client';
import App from './App/index.jsx';
import '../css/index.css';

const rootElement = document.getElementById('app');

if (rootElement) {
    createRoot(rootElement).render(<App />);
}
