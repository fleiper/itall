import React from 'react';
import { useNavigate } from 'react-router-dom';

export default function Layout({ children }) {
  const navigate = useNavigate();

  const handleLogout = () => {
    localStorage.removeItem('token');
    navigate('/login');
  };

  return (
    <div style={{ padding: '20px', fontFamily: 'sans-serif' }}>
      <nav style={{ marginBottom: '20px', display: 'flex', gap: '15px', alignItems: 'center' }}>
        <strong style={{ fontSize: '18px' }}>Gerenciador de Projetos</strong>
        <button onClick={() => navigate('/dashboard')}>Dashboard</button>
        <button onClick={handleLogout} style={{ backgroundColor: '#ff4d4d', color: '#fff', border: 'none', padding: '5px 10px', cursor: 'pointer' }}>Sair</button>
      </nav>
      <hr />
      <main>{children}</main>
    </div>
  );
}