import React, { useState } from 'react';
import Calculator from './components/Calculator';
import QuadraticPanel from './components/QuadraticPanel';
import './App.css';

function App() {
  const [activeTab, setActiveTab] = useState('scientific'); // 'scientific' | 'quadratic'

  return (
    <div className="app-container">
      {/* Header */}
      <header className="app-header">
        <h1 className="app-title">
          <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2.5" strokeLinecap="round" strokeLinejoin="round" style={{ color: 'hsl(var(--primary))', filter: 'drop-shadow(0 0 8px hsla(var(--primary-glow)))' }}>
            <rect x="4" y="2" width="16" height="20" rx="2" ry="2"/>
            <line x1="9" y1="22" x2="15" y2="22"/>
            <line x1="8" y1="6" x2="16" y2="6"/>
            <line x1="16" y1="14" x2="16" y2="18"/>
            <path d="M16 10h.01"/>
            <path d="M12 10h.01"/>
            <path d="M8 10h.01"/>
            <path d="M12 14h.01"/>
            <path d="M8 14h.01"/>
            <path d="M12 18h.01"/>
            <path d="M8 18h.01"/>
          </svg>
          Antigravity Calc
        </h1>
        <p className="app-subtitle">Calculadora Científica & Resolução de Equações — Laravel + React</p>
      </header>

      {/* Navigation Tabs */}
      <div className="nav-tabs">
        <button
          className={`nav-tab ${activeTab === 'scientific' ? 'active' : ''}`}
          onClick={() => setActiveTab('scientific')}
        >
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2.5" strokeLinecap="round" strokeLinejoin="round">
            <line x1="4" y1="9" x2="20" y2="9"/>
            <line x1="4" y1="15" x2="20" y2="15"/>
            <line x1="10" y1="3" x2="8" y2="21"/>
            <line x1="16" y1="3" x2="14" y2="21"/>
          </svg>
          Calculadora Científica
        </button>
        <button
          className={`nav-tab ${activeTab === 'quadratic' ? 'active' : ''}`}
          onClick={() => setActiveTab('quadratic')}
        >
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2.5" strokeLinecap="round" strokeLinejoin="round">
            <rect x="3" y="3" width="18" height="18" rx="2" ry="2"/>
            <line x1="9" y1="9" x2="15" y2="15"/>
            <line x1="15" y1="9" x2="9" y2="15"/>
          </svg>
          Equação do 2º Grau
        </button>
      </div>

      {/* Main Content Area */}
      <main style={{ width: '100%', display: 'flex', justifyContent: 'center' }}>
        {activeTab === 'scientific' ? (
          <Calculator />
        ) : (
          <QuadraticPanel />
        )}
      </main>

      {/* Footer */}
      <footer style={{ marginTop: '3rem', color: 'hsl(var(--txt-muted))', fontSize: '0.8rem', textAlign: 'center' }}>
        <p>&copy; {new Date().getFullYear()} Antigravity Calc. Desenvolvido para fins acadêmicos.</p>
      </footer>
    </div>
  );
}

export default App;
